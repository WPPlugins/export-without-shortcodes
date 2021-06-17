<?php
/*
Plugin Name: Export Without Shortcodes
Description: During the exporting process it converts the shortcodes to HTML.
Author: Jose Mortellaro
Author URI: https://josemortellaro.com
Domain Path: /languages/
Version: 0.0.1
*/
/*  This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.
This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.
*/
defined( 'ABSPATH' ) || exit; // Exit if accessed directly

add_filter( 'the_content_export','eos_ews_do_shortcode_during_export' );
//It filters the content during the exporting process to run the shortcodes
function eos_ews_do_shortcode_during_export( $content ){
  if( class_exists( 'WPBMap' ) ) WPBMap::addAllMappedShortcodes();
  if( class_exists( 'EosbMap' ) ) EosbMap::addAllMappedShortcodes();
  return do_shortcode( $content );
}
