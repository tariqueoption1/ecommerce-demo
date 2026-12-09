<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * JSON endpoints used by the storefront chat widget (assets/js/chat-widget.js).
 * A conversation is identified by a random token kept in the visitor's browser.
 */
class Chat extends CI_Controller {

	const MAX_LENGTH = 1000;

	private $settings;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('chat_model');

		if ($this->input->method() !== 'post')
		{
			$this->_out(array('ok' => FALSE, 'error' => 'Method not allowed.'), 405);
		}
		$this->settings = $this->chat_model->settings();
		if ($this->settings['enabled'] !== '1')
		{
			$this->_out(array('ok' => FALSE, 'error' => 'Chat is currently offline.'), 503);
		}
	}

	/** Visitor sends a message; creates the conversation on the first message. */
	public function send()
	{
		$text = $this->_clean($this->input->post('message'), self::MAX_LENGTH);
		if ($text === '')
		{
			$this->_out(array('ok' => FALSE, 'error' => 'Please type a message.'), 422);
		}

		$conversation = $this->chat_model->find($this->input->post('token'));
		$ip           = $this->input->ip_address();

		if ( ! $conversation)
		{
			if ($this->chat_model->recent_conversations_from_ip($ip, 3600) >= 20)
			{
				$this->_out(array('ok' => FALSE, 'error' => 'Too many chats started. Please try again later.'), 429);
			}
			$conversation = $this->chat_model->create(array(
				'user_id'       => $this->_user_id(),
				'visitor_name'  => trim($this->session->userdata('first_name').' '.$this->session->userdata('last_name')),
				'visitor_email' => (string) $this->session->userdata('email'),
				'page_url'      => $this->_clean($this->input->post('page'), 255),
				'ip_address'    => $ip,
			));
			// keep the greeting in the transcript so the team sees what the visitor saw
			$this->chat_model->add_message($conversation, 'bot', $this->settings['welcome_message']);
		}
		elseif ($this->chat_model->recent_visitor_messages($conversation->id, 60) >= 20)
		{
			$this->_out(array('ok' => FALSE, 'error' => 'You are sending messages too quickly. Please wait a moment.'), 429);
		}

		// a visitor who signs in later gets linked to the conversation
		if ( ! $conversation->user_id && $this->_user_id())
		{
			$link = array('user_id' => $this->_user_id());
			if ($conversation->visitor_email === '')
			{
				$link['visitor_email'] = (string) $this->session->userdata('email');
				$link['visitor_name']  = trim($this->session->userdata('first_name').' '.$this->session->userdata('last_name'));
			}
			$this->chat_model->update($conversation->id, $link);
			$conversation = $this->chat_model->get($conversation->id);
		}

		$this->chat_model->add_message($conversation, 'visitor', $text);
		if ($conversation->status !== 'open')
		{
			$this->chat_model->update($conversation->id, array('status' => 'open'));
		}

		if ($this->chat_model->bot_active($conversation))
		{
			foreach ($this->chat_model->bot_reply($text, $conversation) as $reply)
			{
				$this->chat_model->add_message($conversation, 'bot', $reply['body'], $reply['meta']);
			}
		}

		$this->chat_model->update($conversation->id, array('visitor_unread' => 0));
		$this->_out($this->_state($conversation->id, (int) $this->input->post('after')));
	}

	/** New messages since `after` (the widget polls this). */
	public function poll()
	{
		$conversation = $this->chat_model->find($this->input->post('token'));
		if ( ! $conversation)
		{
			$this->_out(array('ok' => TRUE, 'token' => NULL, 'messages' => array(), 'unread' => 0));
		}
		if ($this->input->post('open'))
		{
			$this->chat_model->update($conversation->id, array('visitor_unread' => 0));
		}
		$this->_out($this->_state($conversation->id, (int) $this->input->post('after')));
	}

	/** Visitor leaves a name + email so the team can follow up. */
	public function contact()
	{
		$conversation = $this->chat_model->find($this->input->post('token'));
		if ( ! $conversation)
		{
			$this->_out(array('ok' => FALSE, 'error' => 'Chat not found.'), 404);
		}

		$name  = $this->_clean($this->input->post('name'), 120);
		$email = $this->_clean($this->input->post('email'), 190);
		if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL))
		{
			$this->_out(array('ok' => FALSE, 'error' => 'Please enter your name and a valid email address.'), 422);
		}

		$this->chat_model->update($conversation->id, array('visitor_name' => $name, 'visitor_email' => $email, 'needs_human' => 1));
		$this->chat_model->add_message($conversation, 'bot',
			'Thanks, '.strtok($name, ' ').'! Our team will reply here, or contact you at '.$email.' if you have left the page.');

		$this->_out($this->_state($conversation->id, (int) $this->input->post('after')));
	}

	/* ------------------------------------------------------------------ */

	private function _state($conversation_id, $after)
	{
		$conversation = $this->chat_model->get($conversation_id);
		return array(
			'ok'          => TRUE,
			'token'       => $conversation->token,
			'messages'    => $this->chat_model->messages($conversation->id, $after),
			'unread'      => (int) $conversation->visitor_unread,
			'has_contact' => $conversation->visitor_email !== '',
			'human'       => $conversation->mode === 'human',
		);
	}

	private function _clean($value, $max)
	{
		$value = str_replace(array("\r\n", "\r"), "\n", (string) $value);
		$value = preg_replace('/[^\P{C}\n]+/u', '', $value);        // control characters
		$value = preg_replace("/\n{3,}/", "\n\n", trim($value));
		return mb_substr($value, 0, $max);
	}

	private function _user_id()
	{
		$id = (int) $this->session->userdata('id');
		return $id > 0 ? $id : NULL;
	}

	private function _out($data, $status = 200)
	{
		set_status_header($status);
		header('Content-Type: application/json; charset=utf-8');
		header('Cache-Control: no-store');
		echo json_encode($data);
		exit;
	}
}
