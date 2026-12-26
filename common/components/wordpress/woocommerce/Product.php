<?php
namespace common\components\wordpress\woocommerce;

/**
 * @property $id	integer	Unique identifier for the resource.READ-ONLY
 * @property $name	string	Product name.
 * @property $slug	string	Product slug.
 * @property $permalink	string	Product URL.READ-ONLY
 * @property $date_created	date-time	The date the product was created, in the site's timezone.READ-ONLY
 * @property $date_created_gmt	date-time	The date the product was created, as GMT.READ-ONLY
 * @property $date_modified	date-time	The date the product was last modified, in the site's timezone.READ-ONLY
 * @property $date_modified_gmt	date-time	The date the product was last modified, as GMT.READ-ONLY
 * @property $type	string	Product type. Options: simple, grouped, external and variable. Default is simple.
 * @property $status	string	Product status (post status). Options: draft, pending, private and publish. Default is publish.
 * @property $featured	boolean	Featured product. Default is false.
 * @property $catalog_visibility	string	Catalog visibility. Options: visible, catalog, search and hidden. Default is visible.
 * @property $description	string	Product description.
 * @property $short_description	string	Product short description.
 * @property $sku	string	Unique identifier.
 * @property $price	string	Current product price.READ-ONLY
 * @property $regular_price	string	Product regular price.
 * @property $sale_price	string	Product sale price.
 * @property $date_on_sale_from	date-time	Start date of sale price, in the site's timezone.
 * @property $date_on_sale_from_gmt	date-time	Start date of sale price, as GMT.
 * @property $date_on_sale_to	date-time	End date of sale price, in the site's timezone.
 * @property $date_on_sale_to_gmt	date-time	End date of sale price, as GMT.
 * @property $price_html	string	Price formatted in HTML.READ-ONLY
 * @property $on_sale	boolean	Shows if the product is on sale.READ-ONLY
 * @property $purchasable	boolean	Shows if the product can be bought.READ-ONLY
 * @property $total_sales	integer	Amount of sales.READ-ONLY
 * @property $virtual	boolean	If the product is virtual. Default is false.
 * @property $downloadable	boolean	If the product is downloadable. Default is false.
 * @property $downloads	array	List of downloadable files. See Product - Downloads properties
 * @property $download_limit	integer	Number of times downloadable files can be downloaded after purchase. Default is -1.
 * @property $download_expiry	integer	Number of days until access to downloadable files expires. Default is -1.
 * @property $external_url	string	Product external URL. Only for external products.
 * @property $button_text	string	Product external button text. Only for external products.
 * @property $tax_status	string	Tax status. Options: taxable, shipping and none. Default is taxable.
 * @property $tax_class	string	Tax class.
 * @property $manage_stock	boolean	Stock management at product level. Default is false.
 * @property $stock_quantity	integer	Stock quantity.
 * @property $stock_status	string	Controls the stock status of the product. Options: instock, outofstock, onbackorder. Default is instock.
 * @property $backorders	string	If managing stock, this controls if backorders are allowed. Options: no, notify and yes. Default is no.
 * @property $backorders_allowed	boolean	Shows if backorders are allowed.READ-ONLY
 * @property $backordered	boolean	Shows if the product is on backordered.READ-ONLY
 * @property $sold_individually	boolean	Allow one item to be bought in a single order. Default is false.
 * @property $weight	string	Product weight.
 * @property $dimensions	object	Product dimensions. See Product - Dimensions properties
 * @property $shipping_required	boolean	Shows if the product need to be shipped.READ-ONLY
 * @property $shipping_taxable	boolean	Shows whether or not the product shipping is taxable.READ-ONLY
 * @property $shipping_class	string	Shipping class slug.
 * @property $shipping_class_id	integer	Shipping class ID.READ-ONLY
 * @property $reviews_allowed	boolean	Allow reviews. Default is true.
 * @property $average_rating	string	Reviews average rating.READ-ONLY
 * @property $rating_count	integer	Amount of reviews that the product have.READ-ONLY
 * @property $related_ids	array	List of related products IDs.READ-ONLY
 * @property $upsell_ids	array	List of up-sell products IDs.
 * @property $cross_sell_ids	array	List of cross-sell products IDs.
 * @property $parent_id	integer	Product parent ID.
 * @property $purchase_note	string	Optional note to send the customer after purchase.
 * @property $categories	array	List of categories. See Product - Categories properties
 * @property $tags	array	List of tags. See Product - Tags properties
 * @property $images	array	List of images. See Product - Images properties
 * @property $attributes	array	List of attributes. See Product - Attributes properties
 * @property $default_attributes	array	Defaults variation attributes. See Product - Default attributes properties
 * @property $variations	array	List of variations IDs.READ-ONLY
 * @property $grouped_products	array	List of grouped products ID.
 * @property $menu_order	integer	Menu order, used to custom sort products.
 * @property $meta_data	array	Meta data. See Product - Meta data properties
 */
class Product extends EndPoint
{
}