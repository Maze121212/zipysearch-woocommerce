<?php
/**
 * ZipySearch Exporter class
 *
 * @package ZipySearch
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ZipySearch Exporter class
 */
class ZipySearch_Exporter {

    /**
     * Batch size for product export
     *
     * @var int
     */
    private $batch_size = 500;

    /**
     * CSV output file handle
     *
     * @var resource|null
     */
    private $output_handle = null;

    /**
     * Constructor
     */
    public function __construct() {
        // Nothing to hook in constructor
    }

    /**
     * Handle export request from REST API
     *
     * @param WP_REST_Request $request Request object.
     * @return WP_REST_Response|WP_Error
     */
    public function handle_export_request( $request ) {
        // Set headers for CSV streaming
        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename="products.csv"' );
        header( 'Cache-Control: no-cache, no-store, must-revalidate' );
        header( 'Pragma: no-cache' );
        header( 'Expires: 0' );

        // Disable output buffering
        while ( ob_get_level() ) {
            ob_end_flush();
        }

        // Export products
        $this->export();

        exit;
    }

    /**
     * Export products to CSV
     *
     * @since 1.0.0
     * @return void
     */
    public function export() {
        // Open output stream for CSV writing
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Writing to php://output for CSV download
        $this->output_handle = fopen( 'php://output', 'w' );

        if ( ! $this->output_handle ) {
            return;
        }

        // Output UTF-8 BOM for Excel compatibility
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- Writing BOM to output stream
        fwrite( $this->output_handle, "\xEF\xBB\xBF" );

        // Output CSV header
        $this->write_csv_line( array(
            'title',
            'link',
            'description',
            'id',
            'price',
            'image link',
            'product type',
            'brand',
            'color',
            'sale_price',
            'qt_vendu',
            'id_model',
            'stocks',
            'reference',
            'barcode',
        ) );

        $offset = 0;

        do {
            $products = $this->get_batch( $offset );

            foreach ( $products as $product ) {
                $wc_product = wc_get_product( $product->ID );

                if ( ! $wc_product ) {
                    continue;
                }

                // Handle variable products
                if ( $wc_product->is_type( 'variable' ) ) {
                    $variations = $wc_product->get_available_variations();

                    if ( ! empty( $variations ) ) {
                        foreach ( $variations as $variation_data ) {
                            $variation = wc_get_product( $variation_data['variation_id'] );
                            if ( $variation && $variation->is_purchasable() ) {
                                $this->write_csv_line( $this->transform_variation( $wc_product, $variation ) );
                                flush();
                            }
                        }
                    } else {
                        // No purchasable variations, export parent
                        $this->write_csv_line( $this->transform( $wc_product ) );
                        flush();
                    }
                } else {
                    // Simple product
                    $this->write_csv_line( $this->transform( $wc_product ) );
                    flush();
                }
            }

            $offset += $this->batch_size;
        } while ( count( $products ) === $this->batch_size );

        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Closing output stream
        fclose( $this->output_handle );
    }

    /**
     * Get batch of products
     *
     * @param int $offset Offset.
     * @return array
     */
    private function get_batch( $offset ) {
        $args = array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => $this->batch_size,
            'offset'         => $offset,
            'orderby'        => 'ID',
            'order'          => 'ASC',
            'fields'         => 'all',
        );

        $query = new WP_Query( $args );

        return $query->posts;
    }

    /**
     * Transform product to CSV row
     *
     * @param WC_Product $product Product object.
     * @return array
     */
    private function transform( $product ) {
        $product_id   = $product->get_id();
        $regular_price = (float) $product->get_regular_price();
        $sale_price    = (float) $product->get_sale_price();
        $price         = (float) $product->get_price();

        // If sale price is lower than regular, use it
        $final_sale_price = '';
        if ( $sale_price > 0 && $sale_price < $regular_price ) {
            $final_sale_price = number_format( $sale_price, 2, '.', '' );
            $display_price    = number_format( $regular_price, 2, '.', '' );
        } else {
            $display_price = number_format( $price > 0 ? $price : $regular_price, 2, '.', '' );
        }

        return array(
            $product->get_name(),                                      // title
            get_permalink( $product_id ),                              // link
            $this->clean_description( $product->get_short_description() ), // description
            $product_id,                                               // id
            $display_price,                                            // price
            $this->get_product_image( $product ),                      // image link
            $this->get_category_path( $product_id ),                   // product type
            $this->get_brand( $product ),                              // brand
            $this->get_color( $product ),                              // color
            $final_sale_price,                                         // sale_price
            (int) get_post_meta( $product_id, 'total_sales', true ),   // qt_vendu
            $product_id,                                               // id_model
            max( 0, (int) $product->get_stock_quantity() ),            // stocks
            (string) $product->get_sku(),                              // reference
            $this->get_barcode( $product ),                            // barcode
        );
    }

    /**
     * Transform variation to CSV row
     *
     * @param WC_Product          $parent Parent product.
     * @param WC_Product_Variation $variation Variation product.
     * @return array
     */
    private function transform_variation( $parent, $variation ) {
        $parent_id    = $parent->get_id();
        $variation_id = $variation->get_id();

        $regular_price = (float) $variation->get_regular_price();
        $sale_price    = (float) $variation->get_sale_price();
        $price         = (float) $variation->get_price();

        // If sale price is lower than regular, use it
        $final_sale_price = '';
        if ( $sale_price > 0 && $sale_price < $regular_price ) {
            $final_sale_price = number_format( $sale_price, 2, '.', '' );
            $display_price    = number_format( $regular_price, 2, '.', '' );
        } else {
            $display_price = number_format( $price > 0 ? $price : $regular_price, 2, '.', '' );
        }

        // Get variation attributes for title
        $attributes   = $variation->get_variation_attributes();
        $attr_names   = array();
        $color        = '';

        foreach ( $attributes as $attr_key => $attr_value ) {
            if ( empty( $attr_value ) ) {
                continue;
            }

            // Get attribute label
            $taxonomy = str_replace( 'attribute_', '', $attr_key );

            if ( taxonomy_exists( $taxonomy ) ) {
                $term = get_term_by( 'slug', $attr_value, $taxonomy );
                if ( $term ) {
                    $attr_names[] = $term->name;

                    // Check for color attribute
                    $tax_label = strtolower( wc_attribute_label( $taxonomy ) );
                    if ( in_array( $tax_label, array( 'color', 'colour', 'couleur' ), true ) ) {
                        $color = $term->name;
                    }
                } else {
                    $attr_names[] = $attr_value;
                }
            } else {
                $attr_names[] = $attr_value;
            }
        }

        $product_name = $parent->get_name();
        if ( ! empty( $attr_names ) ) {
            $product_name .= ' - ' . implode( ' / ', $attr_names );
        }

        // Fallback to parent color if variation doesn't have one
        if ( empty( $color ) ) {
            $color = $this->get_color( $parent );
        }

        // SKU: variation SKU, fallback to parent SKU
        $reference = $variation->get_sku();
        if ( '' === $reference ) {
            $reference = $parent->get_sku();
        }

        return array(
            $product_name,                                                  // title
            $variation->get_permalink(),                                    // link
            $this->clean_description( $parent->get_short_description() ),   // description
            $parent_id . '-' . $variation_id,                               // id
            $display_price,                                                 // price
            $this->get_product_image( $variation, $parent ),                // image link
            $this->get_category_path( $parent_id ),                         // product type
            $this->get_brand( $parent ),                                    // brand
            $color,                                                         // color
            $final_sale_price,                                              // sale_price
            (int) get_post_meta( $parent_id, 'total_sales', true ),         // qt_vendu
            $parent_id,                                                     // id_model
            max( 0, (int) $variation->get_stock_quantity() ),               // stocks
            (string) $reference,                                            // reference
            $this->get_barcode( $variation, $parent ),                      // barcode
        );
    }

    /**
     * Get product image URL
     *
     * @param WC_Product $product Product object.
     * @param WC_Product $parent  Parent product (for variations).
     * @return string
     */
    private function get_product_image( $product, $parent = null ) {
        $image_id = $product->get_image_id();

        // Fallback to parent image for variations
        if ( ! $image_id && $parent ) {
            $image_id = $parent->get_image_id();
        }

        if ( $image_id ) {
            $image_url = wp_get_attachment_image_url( $image_id, 'woocommerce_single' );
            if ( $image_url ) {
                return $image_url;
            }
        }

        return '';
    }

    /**
     * Get category path
     *
     * @param int $product_id Product ID.
     * @return string
     */
    private function get_category_path( $product_id ) {
        $terms = get_the_terms( $product_id, 'product_cat' );

        if ( ! $terms || is_wp_error( $terms ) ) {
            return '';
        }

        // Get the deepest category (most specific)
        $deepest_term = null;
        $max_depth    = -1;

        foreach ( $terms as $term ) {
            $depth = count( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );
            if ( $depth > $max_depth ) {
                $max_depth    = $depth;
                $deepest_term = $term;
            }
        }

        if ( ! $deepest_term ) {
            return '';
        }

        // Build path from root to deepest
        $path      = array();
        $ancestors = get_ancestors( $deepest_term->term_id, 'product_cat', 'taxonomy' );
        $ancestors = array_reverse( $ancestors );

        foreach ( $ancestors as $ancestor_id ) {
            $ancestor = get_term( $ancestor_id, 'product_cat' );
            if ( $ancestor && ! is_wp_error( $ancestor ) ) {
                $path[] = $ancestor->name;
            }
        }

        $path[] = $deepest_term->name;

        return implode( ' > ', $path );
    }

    /**
     * Get product brand
     *
     * @param WC_Product $product Product object.
     * @return string
     */
    private function get_brand( $product ) {
        $product_id = $product->get_id();

        // Try common brand taxonomies
        $brand_taxonomies = array(
            'pa_brand',       // Product attribute brand
            'pa_marque',      // Product attribute marque (French)
            'product_brand',  // YITH WooCommerce Brands
            'pwb-brand',      // Perfect WooCommerce Brands
        );

        foreach ( $brand_taxonomies as $taxonomy ) {
            if ( taxonomy_exists( $taxonomy ) ) {
                $terms = get_the_terms( $product_id, $taxonomy );
                if ( $terms && ! is_wp_error( $terms ) ) {
                    return $terms[0]->name;
                }
            }
        }

        // Try product attributes
        $attributes = $product->get_attributes();
        foreach ( $attributes as $attribute ) {
            $attr_name = strtolower( $attribute->get_name() );
            if ( in_array( $attr_name, array( 'brand', 'marque', 'pa_brand', 'pa_marque' ), true ) ) {
                $options = $attribute->get_options();
                if ( ! empty( $options ) ) {
                    // If it's a taxonomy attribute
                    if ( $attribute->is_taxonomy() ) {
                        $term = get_term( $options[0] );
                        if ( $term && ! is_wp_error( $term ) ) {
                            return $term->name;
                        }
                    } else {
                        return $options[0];
                    }
                }
            }
        }

        return '';
    }

    /**
     * Get product color
     *
     * @param WC_Product $product Product object.
     * @return string
     */
    private function get_color( $product ) {
        $product_id = $product->get_id();

        // Try common color taxonomies
        $color_taxonomies = array(
            'pa_color',   // Product attribute color
            'pa_colour',  // Product attribute colour (British)
            'pa_couleur', // Product attribute couleur (French)
        );

        foreach ( $color_taxonomies as $taxonomy ) {
            if ( taxonomy_exists( $taxonomy ) ) {
                $terms = get_the_terms( $product_id, $taxonomy );
                if ( $terms && ! is_wp_error( $terms ) ) {
                    return $terms[0]->name;
                }
            }
        }

        // Try product attributes
        $attributes = $product->get_attributes();
        foreach ( $attributes as $attribute ) {
            $attr_name = strtolower( $attribute->get_name() );
            if ( in_array( $attr_name, array( 'color', 'colour', 'couleur', 'pa_color', 'pa_colour', 'pa_couleur' ), true ) ) {
                $options = $attribute->get_options();
                if ( ! empty( $options ) ) {
                    // If it's a taxonomy attribute
                    if ( $attribute->is_taxonomy() ) {
                        $term = get_term( $options[0] );
                        if ( $term && ! is_wp_error( $term ) ) {
                            return $term->name;
                        }
                    } else {
                        return $options[0];
                    }
                }
            }
        }

        return '';
    }

    /**
     * Get product barcode (GTIN/UPC/EAN/ISBN)
     *
     * Mirrors the PrestaShop module's ean13/upc export field.
     * Uses WooCommerce 9.2+ native global unique id, with fallbacks to
     * the stored post meta and to the parent product for variations.
     *
     * @param WC_Product $product Product object.
     * @param WC_Product $parent  Parent product (for variations).
     * @return string
     */
    private function get_barcode( $product, $parent = null ) {
        $barcode = '';

        // WooCommerce 9.2+ native GTIN/UPC/EAN/ISBN field
        if ( method_exists( $product, 'get_global_unique_id' ) ) {
            $barcode = $product->get_global_unique_id();
        }

        // Fallback to stored post meta (older WC or third-party storage)
        if ( empty( $barcode ) ) {
            $barcode = get_post_meta( $product->get_id(), '_global_unique_id', true );
        }

        // Fallback to parent for variations without their own barcode
        if ( empty( $barcode ) && $parent ) {
            $barcode = $this->get_barcode( $parent );
        }

        return $barcode ? (string) $barcode : '';
    }

    /**
     * Clean description text
     *
     * @param string $description Description.
     * @return string
     */
    private function clean_description( $description ) {
        // Explicitly set flags for cross-version PHP compatibility (PHP 8.1+ changed defaults)
        $description = wp_strip_all_tags( html_entity_decode( $description, ENT_QUOTES | ENT_HTML401, 'UTF-8' ) );
        $description = preg_replace( '/\s+/', ' ', trim( $description ) );

        return $description;
    }

    /**
     * Write a CSV line to the output stream
     *
     * Uses fputcsv with semicolon delimiter for proper CSV formatting.
     * Data comes from WooCommerce product fields and is already stored safely in the database.
     * We cast to string to ensure proper CSV formatting.
     *
     * @param array $fields Fields to write.
     * @return void
     */
    private function write_csv_line( $fields ) {
        if ( ! $this->output_handle ) {
            return;
        }

        // Ensure each field is properly cast to string for CSV output
        // Data originates from WooCommerce product fields stored in the database
        $safe_fields = array_map( 'strval', $fields );

        // Use fputcsv with semicolon delimiter - handles proper CSV escaping
        fputcsv( $this->output_handle, $safe_fields, ';', '"', '\\' );
    }
}
