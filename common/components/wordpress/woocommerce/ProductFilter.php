<?php
namespace common\components\wordpress\woocommerce;

/**
 * @property $context	string	Scope under which the request is made; determines fields present in response. Options: view and edit. Default is view.
 * @property $page	integer	Current page of the collection. Default is 1.
 * @property $per_page	integer	Maximum number of items to be returned in result set. Default is 10.
 * @property $search	string	Limit results to those matching a string.
 * @property $after	string	Limit response to resources published after a given ISO8601 compliant date.
 * @property $before	string	Limit response to resources published before a given ISO8601 compliant date.
 * @property $exclude	array	Ensure result set excludes specific IDs.
 * @property $include	array	Limit result set to specific ids.
 * @property $offset	integer	Offset the result set by a specific number of items.
 * @property $order	string	Order sort attribute ascending or descending. Options: asc and desc. Default is desc.
 * @property $orderby	string	Sort collection by object attribute. Options: date, id, include, title, slug, price, popularity and rating. Default is date.
 * @property $parent	array	Limit result set to those of particular parent IDs.
 * @property $parent_exclude	array	Limit result set to all items except those of a particular parent ID.
 * @property $slug	string	Limit result set to products with a specific slug.
 * @property $status	string	Limit result set to products assigned a specific status. Options: any, draft, pending, private and publish. Default is any.
 * @property $type	string	Limit result set to products assigned a specific type. Options: simple, grouped, external and variable.
 * @property $sku	string	Limit result set to products with a specific SKU.
 * @property $featured	boolean	Limit result set to featured products.
 * @property $category	string	Limit result set to products assigned a specific category ID.
 * @property $tag	string	Limit result set to products assigned a specific tag ID.
 * @property $shipping_class	string	Limit result set to products assigned a specific shipping class ID.
 * @property $attribute	string	Limit result set to products with a specific attribute.
 * @property $attribute_term	string	Limit result set to products with a specific attribute term ID (required an assigned attribute).
 * @property $tax_class	string	Limit result set to products with a specific tax class. Default options: standard, reduced-rate and zero-rate.
 * @property $on_sale	boolean	Limit result set to products on sale.
 * @property $min_price	string	Limit result set to products based on a minimum price.
 * @property $max_price	string	Limit result set to products based on a maximum price.
 * @property $stock_status	string	Limit result set to products with specified stock status. Options: instock, outofstock and onbackorder.
 *
 */
class ProductFilter extends EndPoint
{
}