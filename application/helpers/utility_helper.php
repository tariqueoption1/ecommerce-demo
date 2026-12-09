<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if ( ! function_exists('asset_url'))
{
	function asset_url()
	{
		return base_url().'assets/';
	}
}

if ( ! function_exists('admin_asset_url'))
{
	function admin_asset_url()
	{
		return base_url().'admin_assets/';
	}
}

if ( ! function_exists('e'))
{
	/** HTML-escape a value for output. */
	function e($value)
	{
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}
}

if ( ! function_exists('to_price'))
{
	/** Convert a stored price string (e.g. "24999.00 ") to a float. */
	function to_price($value)
	{
		return (float) preg_replace('/[^0-9.]/', '', (string) $value);
	}
}

if ( ! function_exists('money'))
{
	/** Format an amount with the store currency, e.g. ₹24,999 */
	function money($value)
	{
		$amount   = to_price($value);
		$decimals = (floor($amount) == $amount) ? 0 : 2;
		$currency = config_item('currency') ?: '₹';
		return $currency.number_format($amount, $decimals);
	}
}

if ( ! function_exists('product_image_url'))
{
	function product_image_url($file)
	{
		return asset_url().'images/products/'.rawurlencode((string) $file);
	}
}

if ( ! function_exists('brand_image_url'))
{
	function brand_image_url($file)
	{
		return asset_url().'images/brands/'.rawurlencode((string) $file);
	}
}

if ( ! function_exists('discount_percent'))
{
	/** Percentage saved between old and new price (0 when there is no saving). */
	function discount_percent($old, $new)
	{
		$old = to_price($old);
		$new = to_price($new);
		return ($old > $new && $old > 0) ? (int) round(($old - $new) / $old * 100) : 0;
	}
}

if ( ! function_exists('spec_rows'))
{
	/**
	 * Turn the plain-text specification ("Label<TAB>Value" per line)
	 * into an array of [label, value] pairs for display.
	 */
	function spec_rows($text)
	{
		$rows = array();
		foreach (preg_split('/\r\n|\r|\n/', (string) $text) as $line)
		{
			$line = trim(strip_tags($line));
			if ($line === '') continue;
			$parts = preg_split('/\t+|\s{2,}/', $line, 2);
			$rows[] = array(trim($parts[0]), isset($parts[1]) ? trim($parts[1]) : '');
		}
		return $rows;
	}
}

if ( ! function_exists('csrf_field'))
{
	/** Hidden CSRF input for POST forms (used by the admin panel). */
	function csrf_field()
	{
		$CI =& get_instance();
		if ( ! config_item('csrf_protection')) return '';
		return '<input type="hidden" name="'.e($CI->security->get_csrf_token_name()).'" value="'.e($CI->security->get_csrf_hash()).'">';
	}
}
