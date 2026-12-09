<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search_product_model extends CI_Model
{
	/**
	 * Active products for the shop grid.
	 *
	 * @param array $filters  keys: q (keyword), brand (brand name), brand_id, color, sort
	 */
	public function products(array $filters = array())
	{
		$this->db->select('products.*, brands.brand_name')
		         ->from('products')
		         ->join('brands', 'brands.id = products.brand_id', 'left')
		         ->where('products.is_active', 1);

		if ( ! empty($filters['q']))
		{
			$this->db->group_start()
			         ->like('products.pdt_name', $filters['q'])
			         ->or_like('products.brand', $filters['q'])
			         ->or_like('products.pdt_color', $filters['q'])
			         ->or_like('products.pdt_sku', $filters['q'])
			         ->group_end();
		}
		if ( ! empty($filters['brand']))    $this->db->where('products.brand', $filters['brand']);
		if ( ! empty($filters['brand_id'])) $this->db->where('products.brand_id', (int) $filters['brand_id']);
		if ( ! empty($filters['color']))    $this->db->where('products.pdt_color', $filters['color']);

		$sort = isset($filters['sort']) ? $filters['sort'] : '';
		switch ($sort)
		{
			case 'price_asc':  $this->db->order_by('CAST(TRIM(products.new_pdt_cost) AS DECIMAL(12,2))', 'ASC', FALSE); break;
			case 'price_desc': $this->db->order_by('CAST(TRIM(products.new_pdt_cost) AS DECIMAL(12,2))', 'DESC', FALSE); break;
			case 'name':       $this->db->order_by('products.pdt_name', 'ASC'); break;
			default:           $this->db->order_by('products.id', 'DESC');
		}

		return $this->db->get()->result();
	}

	/** Distinct values of a column among active products (for filter lists), with counts. */
	public function facet($column)
	{
		$allowed = array('brand', 'pdt_color');
		if ( ! in_array($column, $allowed, TRUE)) return array();

		return $this->db->select($column.' AS value, COUNT(*) AS total', FALSE)
		                ->from('products')
		                ->where('is_active', 1)
		                ->where($column.' !=', '')
		                ->group_by($column)
		                ->order_by($column, 'ASC')
		                ->get()->result();
	}
}
