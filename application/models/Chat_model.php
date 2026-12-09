<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Store chatbot + live chat.
 *
 * The bot answers from admin-managed FAQs, searches products, looks up orders
 * by ID and hands the conversation to a human (Admin > Live chat) when it can't help.
 */
class Chat_model extends CI_Model {

	private $settings_cache;
	private $ready;

	private $greetings = array('hi', 'hii', 'hiii', 'hello', 'helo', 'hey', 'heya', 'hola', 'namaste', 'good', 'morning',
		'afternoon', 'evening', 'there', 'sir', 'mam', 'madam', 'team', 'yo');
	/** "thanks", "ok", "no thanks", "that's all" ... */
	private $thanks = array('thanks', 'thank', 'you', 'thx', 'ty', 'ok', 'okay', 'great', 'cool', 'fine', 'nice', 'bye',
		'goodbye', 'got', 'it', 'awesome', 'perfect', 'so', 'much', 'very', 'alright', 'no', 'nope', 'nothing', 'else',
		'that', 'thats', 's', 'all', 'good', 'done', 'for', 'now', 'k', 'kk');
	/** words ignored when matching FAQs / searching products */
	private $stopwords = array('a', 'an', 'the', 'is', 'are', 'am', 'was', 'be', 'do', 'does', 'did', 'you', 'your', 'i', 'me',
		'my', 'we', 'our', 'us', 'it', 'its', 'this', 'that', 'of', 'for', 'to', 'in', 'on', 'at', 'with', 'and', 'or', 'what',
		'whats', 'which', 'how', 'when', 'where', 'who', 'why', 'can', 'could', 'would', 'will', 'should', 'please', 'pls',
		'plz', 'want', 'need', 'have', 'has', 'any', 'some', 'there', 'about', 'tell', 'show', 'give', 'get', 'know', 'much',
		'many', 'price', 'prices', 'cost', 'rate', 'rs', 'inr', 'rupees', 'available', 'availability', 'stock', 'buy', 'sell',
		'selling', 'purchase', 'phone', 'phones', 'mobile', 'mobiles', 'smartphone', 'model', 'latest', 'new', 'best', 'cheap',
		'hi', 'hello', 'hey', 'is', 'from', 'if', 'like', 'also', 'still', 'now', 'today', 'than', 'then', 'there', 'here',
		'yes', 'no', 'not', 'ok', 'okay', 'thanks', 'thank', 'sir', 'mam', 'look', 'looking', 'find', 'search');

	/* ------------------------------------------------------------------ *
	 * Settings
	 * ------------------------------------------------------------------ */

	/** TRUE once chatbot.sql has been imported. */
	public function ready()
	{
		if ($this->ready === NULL)
		{
			$this->ready = $this->db->table_exists('chat_settings') && $this->db->table_exists('chat_conversations');
		}
		return $this->ready;
	}

	public function defaults()
	{
		$shop = (string) $this->config->item('shop_name');
		return array(
			'enabled'          => '1',
			'bot_name'         => $shop.' Assistant',
			'subtitle'         => 'We typically reply in a few minutes',
			'welcome_message'  => "Hi! I'm the ".$shop." assistant.\nAsk me about products, prices, delivery or your order status.",
			'fallback_message' => "Sorry, I don't have an answer for that yet. I've passed your message to our team and they will reply here as soon as possible.",
			'handoff_message'  => "Sure! I've let our team know. Someone will reply here shortly.",
			'quick_replies'    => "Track my order\nDelivery charges\nPayment options\nTalk to a person",
			'primary_color'    => '#fed700',
			'text_color'       => '#111111',
			'position'         => 'right',
			'product_search'   => '1',
			'order_lookup'     => '1',
			'ask_contact'      => '1',
			'human_timeout'    => '30',
		);
	}

	public function settings()
	{
		if ($this->settings_cache === NULL)
		{
			$s = $this->defaults();
			if ( ! $this->ready())
			{
				$s['enabled'] = '0';
				return $this->settings_cache = $s;
			}
			foreach ($this->db->get('chat_settings')->result() as $row)
			{
				if (array_key_exists($row->name, $s)) $s[$row->name] = $row->value;
			}
			$this->settings_cache = $s;
		}
		return $this->settings_cache;
	}

	public function save_settings(array $values)
	{
		$defaults = $this->defaults();
		foreach ($values as $name => $value)
		{
			if (array_key_exists($name, $defaults))
			{
				$this->db->replace('chat_settings', array('name' => $name, 'value' => (string) $value));
			}
		}
		$this->settings_cache = NULL;
	}

	public function quick_replies()
	{
		$s = $this->settings();
		return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $s['quick_replies'])), 'strlen'));
	}

	/* ------------------------------------------------------------------ *
	 * Conversations & messages
	 * ------------------------------------------------------------------ */

	public function find($token)
	{
		if ( ! is_string($token) || ! preg_match('/^[a-f0-9]{48}$/', $token)) return NULL;
		return $this->db->where('token', $token)->get('chat_conversations')->row();
	}

	public function get($id)
	{
		return $this->db->where('id', (int) $id)->get('chat_conversations')->row();
	}

	public function create(array $data)
	{
		$now = date('Y-m-d H:i:s');
		$this->db->insert('chat_conversations', array_merge(array(
			'token'           => bin2hex(random_bytes(24)),
			'last_message_at' => $now,
			'created_at'      => $now,
		), $data));
		return $this->get($this->db->insert_id());
	}

	public function update($id, array $data)
	{
		$this->db->where('id', (int) $id)->update('chat_conversations', $data);
	}

	public function add_message($conversation, $sender, $body, $meta = NULL)
	{
		$now = date('Y-m-d H:i:s');
		$this->db->insert('chat_messages', array(
			'conversation_id' => $conversation->id,
			'sender'          => $sender,
			'body'            => $body,
			'meta'            => $meta ? json_encode($meta) : NULL,
			'created_at'      => $now,
		));
		$id = (int) $this->db->insert_id();

		$this->db->set('last_message', mb_substr(($sender === 'visitor' ? '' : ucfirst($sender).': ').preg_replace('/\s+/u', ' ', $body), 0, 250))
		         ->set('last_message_at', $now);
		if ($sender === 'visitor')
		{
			$this->db->set('admin_unread', 'admin_unread + 1', FALSE);
		}
		else
		{
			$this->db->set('visitor_unread', 'visitor_unread + 1', FALSE);
		}
		$this->db->where('id', $conversation->id)->update('chat_conversations');
		return $id;
	}

	/** Messages of a conversation, newer than $after, ready for JSON / views. */
	public function messages($conversation_id, $after = 0)
	{
		$rows = $this->db->where('conversation_id', (int) $conversation_id)->where('id >', (int) $after)
		                 ->order_by('id', 'asc')->limit(300)->get('chat_messages')->result();
		$out = array();
		foreach ($rows as $r)
		{
			$out[] = array(
				'id'     => (int) $r->id,
				'sender' => $r->sender,
				'body'   => $r->body,
				'meta'   => $r->meta ? json_decode($r->meta, TRUE) : NULL,
				'time'   => date('H:i', strtotime($r->created_at)),
				'date'   => $r->created_at,
			);
		}
		return $out;
	}

	public function recent_visitor_messages($conversation_id, $seconds)
	{
		return $this->db->where('conversation_id', (int) $conversation_id)->where('sender', 'visitor')
		                ->where('created_at >=', date('Y-m-d H:i:s', time() - $seconds))->count_all_results('chat_messages');
	}

	public function recent_conversations_from_ip($ip, $seconds)
	{
		return $this->db->where('ip_address', $ip)->where('created_at >=', date('Y-m-d H:i:s', time() - $seconds))
		                ->count_all_results('chat_conversations');
	}

	/** Should the bot answer the visitor right now (or is a human handling it)? */
	public function bot_active($conversation)
	{
		if ($conversation->mode !== 'human') return TRUE;

		$s       = $this->settings();
		$last    = $this->db->select_max('created_at', 'at')->where('conversation_id', $conversation->id)->where('sender', 'admin')->get('chat_messages')->row();
		$timeout = max(1, (int) $s['human_timeout']) * 60;
		if ($last && $last->at && strtotime($last->at) > time() - $timeout) return FALSE;

		// the team has been quiet for a while: let the bot help again
		$this->update($conversation->id, array('mode' => 'bot'));
		return TRUE;
	}

	/* ------------------------------------------------------------------ *
	 * Admin inbox
	 * ------------------------------------------------------------------ */

	public function inbox($filter)
	{
		$this->db->select('id, visitor_name, visitor_email, user_id, status, mode, needs_human, admin_unread, last_message, last_message_at, created_at')
		         ->from('chat_conversations');
		if ($filter === 'waiting')    $this->db->where('status', 'open')->group_start()->where('needs_human', 1)->or_where('admin_unread >', 0)->group_end();
		elseif ($filter === 'open')   $this->db->where('status', 'open');
		elseif ($filter === 'closed') $this->db->where('status', 'closed');
		return $this->db->order_by('needs_human', 'desc')->order_by('last_message_at', 'desc')->limit(200)->get()->result();
	}

	public function inbox_counts()
	{
		return array(
			'waiting' => $this->db->where('status', 'open')->group_start()->where('needs_human', 1)->or_where('admin_unread >', 0)->group_end()->count_all_results('chat_conversations'),
			'open'    => $this->db->where('status', 'open')->count_all_results('chat_conversations'),
			'closed'  => $this->db->where('status', 'closed')->count_all_results('chat_conversations'),
			'all'     => $this->db->count_all('chat_conversations'),
		);
	}

	public function delete($id)
	{
		$this->db->where('conversation_id', (int) $id)->delete('chat_messages');
		$this->db->where('id', (int) $id)->delete('chat_conversations');
	}

	/* ------------------------------------------------------------------ *
	 * The bot
	 * ------------------------------------------------------------------ */

	/**
	 * Work out the bot's answer to a visitor message.
	 *
	 * @param  string      $text
	 * @param  object|null $conversation  NULL for a dry run (admin "test the bot")
	 * @return array       list of array('body' => string, 'meta' => array|null)
	 */
	public function bot_reply($text, $conversation = NULL)
	{
		$s      = $this->settings();
		$tokens = $this->tokens($text);

		// 1. an order ID anywhere in the message
		if ($s['order_lookup'] === '1' && preg_match('/\b(OM[0-9A-Z]{8,40})\b/i', $text, $m))
		{
			return array($this->order_reply(strtoupper($m[1])));
		}

		// 2. asking for a person
		if (preg_match('/\b(human|agent|real person|a person|someone|somebody|representative|executive|customer care|customer support|talk to|speak to|call me|call back|callback)\b/i', $text))
		{
			return array($this->handoff($conversation, $s['handoff_message']));
		}

		// 3. small talk
		if ($tokens && ! array_diff($tokens, $this->greetings))
		{
			$name = $conversation && $conversation->visitor_name !== '' ? ' '.strtok($conversation->visitor_name, ' ') : '';
			return array(array('body' => 'Hello'.$name.'! How can I help you today?', 'meta' => NULL));
		}
		if ($tokens && ! array_diff($tokens, $this->thanks))
		{
			return array(array('body' => 'Happy to help! If you need anything else, just type it here.', 'meta' => NULL));
		}
		if (preg_match("/\b(your name|who are you|who r u|are you (a )?(bot|robot|human|real)|what are you)\b/i", $text))
		{
			return array(array('body' => "I'm ".$s['bot_name'].", the store's virtual assistant. I can find products and prices, check an order's status or answer common questions. Type \"talk to a person\" any time to reach our team.", 'meta' => NULL));
		}

		// 4. FAQ answers and product search
		list($faq, $score) = $this->match_faq($tokens);
		$products = ($s['product_search'] === '1' && $score < 2) ? $this->find_products($tokens) : array();

		if ($faq && ($score >= 2 || ! $products))
		{
			if ($conversation) $this->db->set('hits', 'hits + 1', FALSE)->where('id', $faq->id)->update('chat_faqs');
			return array(array('body' => $faq->answer, 'meta' => array('faq' => (int) $faq->id)));
		}
		if ($products)
		{
			$query = implode(' ', array_diff($tokens, $this->stopwords));
			return array(array(
				'body' => count($products) === 1 ? 'Here is what I found:' : 'Here are the closest matches:',
				'meta' => array(
					'products' => $products,
					'link'     => array('url' => site_url('welcome/search_products?keyword='.rawurlencode($query)), 'label' => 'See all results'),
				),
			));
		}

		// 5. no idea: hand over to the team
		return array($this->handoff($conversation, $s['fallback_message']));
	}

	/** Best matching active FAQ: array(row|null, score). */
	public function match_faq(array $tokens)
	{
		if ( ! $tokens) return array(NULL, 0);

		$stems    = array_map(array($this, 'stem'), $tokens);
		$haystack = ' '.implode(' ', $stems).' ';
		$content  = array_diff($stems, array_map(array($this, 'stem'), $this->stopwords));

		$best = NULL;
		$best_score = 0;
		foreach ($this->db->where('is_active', 1)->order_by('sort_order', 'asc')->order_by('id', 'asc')->get('chat_faqs')->result() as $faq)
		{
			$score = 0;
			foreach (explode(',', $faq->keywords) as $keyword)
			{
				$words = array_map(array($this, 'stem'), $this->tokens($keyword));
				if ($words && strpos($haystack, ' '.implode(' ', $words).' ') !== FALSE)
				{
					$score += count($words);
				}
			}
			// words shared with the question itself count a little
			$question = array_diff(array_map(array($this, 'stem'), $this->tokens($faq->question)), array_map(array($this, 'stem'), $this->stopwords));
			$score += 0.5 * count(array_intersect(array_unique($content), $question));

			if ($score > $best_score)
			{
				$best = $faq;
				$best_score = $score;
			}
		}
		return array($best_score >= 1 ? $best : NULL, $best_score);
	}

	private function find_products(array $tokens)
	{
		$terms = array_values(array_unique(array_filter(array_diff($tokens, $this->stopwords), function ($t) {
			return mb_strlen($t) >= 2;
		})));
		// need at least one "real" word, not just "11" or "5g"
		$has_word = FALSE;
		foreach ($terms as $t) if (mb_strlen($t) >= 3 && preg_match('/\p{L}/u', $t)) $has_word = TRUE;
		if ( ! $has_word) return array();
		$terms = array_slice($terms, 0, 6);

		$this->db->select('id, pdt_name, brand, new_pdt_cost, old_pdt_cost, pdt_image, pdt_stk')
		         ->from('products')->where('is_active', 1)->group_start();
		foreach ($terms as $t)
		{
			$this->db->or_like('pdt_name', $t)->or_like('brand', $t);
		}
		$rows = $this->db->group_end()->limit(80)->get()->result();

		$scored = array();
		foreach ($rows as $p)
		{
			$name  = ' '.implode(' ', $this->tokens($p->brand.' '.$p->pdt_name)).' ';
			$score = 0;
			foreach ($terms as $t)
			{
				if (strpos($name, ' '.$t.' ') !== FALSE)      $score += preg_match('/\p{L}/u', $t) ? 2 : 1.5;
				elseif (mb_strlen($t) >= 3 && strpos($name, $t) !== FALSE) $score += 1;
			}
			if ($score > 0) $scored[] = array($score, $p);
		}
		if ( ! $scored) return array();

		usort($scored, function ($a, $b) {
			return $b[0] == $a[0] ? ((int) $b[1]->pdt_stk > 0) - ((int) $a[1]->pdt_stk > 0) : ($b[0] > $a[0] ? 1 : -1);
		});
		$top = $scored[0][0];

		$out = array();
		foreach ($scored as $item)
		{
			if ($item[0] < $top - 1.5 || count($out) >= 3) break;
			$p   = $item[1];
			$off = discount_percent($p->old_pdt_cost, $p->new_pdt_cost);
			$out[] = array(
				'id'       => (int) $p->id,
				'name'     => $p->pdt_name,
				'price'    => money($p->new_pdt_cost),
				'mrp'      => $off ? money($p->old_pdt_cost) : '',
				'off'      => $off,
				'in_stock' => (int) $p->pdt_stk > 0,
				'image'    => product_image_url($p->pdt_image),
				'url'      => site_url('welcome/single_product/'.(int) $p->id),
			);
		}
		return $out;
	}

	private function order_reply($order_id)
	{
		$o = $this->db->where('order_id', $order_id)->get('orders')->row();
		if ( ! $o)
		{
			return array('body' => "I couldn't find an order with the ID ".$order_id.". Please check the ID in your order confirmation and try again.", 'meta' => NULL);
		}
		$body = "Here is the status of order ".$o->order_id.":\n"
		      ."Placed on: ".date('j M Y', strtotime($o->created_at))."\n"
		      ."Payment: ".ucfirst($o->payment_status)."\n"
		      ."Shipment: ".ucfirst($o->shipment_status ?: 'processing')."\n"
		      ."Order total: ".money($o->amount_payable);
		return array('body' => $body, 'meta' => array(
			'link' => array('url' => site_url('welcome/track_order?orderid='.rawurlencode($o->order_id)), 'label' => 'View order details'),
		));
	}

	private function handoff($conversation, $message)
	{
		$s    = $this->settings();
		$meta = array('handoff' => TRUE);
		if ($conversation && $conversation->needs_human)
		{
			// already waiting for the team: don't repeat the full hand-off (or the contact form)
			return array('body' => 'Our team has your messages and will reply here as soon as possible.', 'meta' => $meta);
		}
		if ($conversation)
		{
			$this->update($conversation->id, array('needs_human' => 1));
			if ($s['ask_contact'] === '1' && $conversation->visitor_email === '') $meta['contact_form'] = TRUE;
		}
		return array('body' => $message, 'meta' => $meta);
	}

	/* ------------------------------------------------------------------ *
	 * Text helpers
	 * ------------------------------------------------------------------ */

	/** lower-case words / numbers of a string */
	public function tokens($text)
	{
		$text = trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower((string) $text)));
		return $text === '' ? array() : explode(' ', $text);
	}

	/** very small stemmer so "charges" matches "charge" */
	public function stem($word)
	{
		return (mb_strlen($word) > 3 && substr($word, -1) === 's' && substr($word, -2) !== 'ss') ? substr($word, 0, -1) : $word;
	}
}
