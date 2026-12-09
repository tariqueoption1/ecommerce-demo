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
	 * Turn the plain-text specification into display rows.
	 *
	 * Each row is array(label, value, type) where type is:
	 *   'row'     - "Label<TAB>Value"
	 *   'heading' - a section title (a value-less line followed by label/value rows)
	 *   'note'    - any other free-text line
	 *
	 * Handles "Label<TAB>Sub<TAB>Value" and "Label<TAB>Sub<TAB>" + value on the next line.
	 */
	function spec_rows($text)
	{
		// list items / line breaks pasted as HTML become separate lines
		$text  = preg_replace('#<\s*(br\s*/?|/li|/p|/tr|/div)\s*>#i', "\n", (string) $text);
		$text  = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
		$lines = array();
		foreach (preg_split('/\r\n|\r|\n/', $text) as $line)
		{
			$line = rtrim($line, " \r\n");
			if (trim($line) !== '') $lines[] = $line;
		}
		// the first line is often just "<Product> Full Specifications"
		if ($lines && preg_match('/full\s+spec/i', $lines[0])) array_shift($lines);

		$split = function ($line) {
			return array_values(array_filter(array_map('trim', preg_split('/\t|\s{2,}/', trim($line))), 'strlen'));
		};
		$has_pair = function ($line) use ($split) { return count($split($line)) >= 2; };

		$rows = array();
		for ($i = 0, $n = count($lines); $i < $n; $i++)
		{
			$line  = $lines[$i];
			$parts = $split($line);

			if (count($parts) >= 2)
			{
				// "NETWORK<TAB>Technology<TAB>" followed by the value on its own line
				if (substr($line, -1) === "\t" && isset($lines[$i + 1]) && ! $has_pair($lines[$i + 1]))
				{
					$parts[] = trim($lines[++$i]);
				}
				// GSMArena style "SECTION<TAB>Key<TAB>Value": emit the section as a heading
				if (count($parts) >= 3)
				{
					$rows[] = array(array_shift($parts), '', 'heading');
				}
				$label  = array_shift($parts);
				$rows[] = array($label, implode(', ', $parts), 'row');
			}
			else
			{
				$label   = rtrim($parts[0], ':');
				// short plain titles ("General", "Display") followed by label/value rows
				$heading = mb_strlen($label) <= 30 && ! preg_match('/[\d()]/', $label)
					&& isset($lines[$i + 1]) && $has_pair($lines[$i + 1]);
				$rows[]  = array($label, '', $heading ? 'heading' : 'note');
			}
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
