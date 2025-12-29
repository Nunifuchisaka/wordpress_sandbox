<?php
/**
 * Plugin Name: Nunifuchisaka Custom Fields
 * Description: カスタマイズ可能な軽量カスタムフィールド管理プラグイン（リピーター対応版）
 * Version: 2.1.0
 * Author: Nunifuchisaka
 * License: GPL2
 * Text Domain: nunifuchisaka-custom-fields
 */

namespace NCF;

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

class Custom_Fields {

  private $prefix = 'ncf_';
  private $nonce  = 'ncf_nonce_action';

  public function __construct() {
    add_action( 'add_meta_boxes', [ $this, 'register_meta_boxes' ] );
    add_action( 'save_post', [ $this, 'save_meta_data' ] );
    
    // 変更点: admin_footer ではなく admin_enqueue_scripts を使用
    add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
  }

  /**
   * 管理画面用リソース（JS）の読み込み
   */
  public function enqueue_admin_assets() {
    wp_enqueue_script(
      'ncf-admin-script',
      plugins_url( 'js/ncf-admin.js', __FILE__ ), // パスを 'js/...' に変更
      [ 'jquery' ],
      '1.0.0',
      true
    );
  }

  /**
   * メタボックス登録
   */
  public function register_meta_boxes() {
    $configs = apply_filters( 'ncf_register_fields', [] );

    if ( empty( $configs ) || ! is_array( $configs ) ) {
      return;
    }

    foreach ( $configs as $box_id => $box_args ) {
      add_meta_box(
        $box_id,
        $box_args['title'] ?? 'Custom Fields',
        [ $this, 'render_meta_box' ],
        $box_args['screen'] ?? 'post',
        $box_args['context'] ?? 'advanced',
        $box_args['priority'] ?? 'default',
        $box_args['fields'] ?? []
      );
    }
  }

  /**
   * 入力フォーム描画
   */
  public function render_meta_box( $post, $callback_args ) {
    wp_nonce_field( $this->nonce, $this->nonce . '_field' );
    $fields = $callback_args['args'];

    if ( empty( $fields ) ) return;

    echo '<table class="form-table"><tbody>';

    foreach ( $fields as $field ) {
      $key      = $field['key'];
      $meta_key = $this->prefix . $key;
      $value    = get_post_meta( $post->ID, $meta_key, true );
      
      echo '<tr>';
      echo '<th style="width:20%"><label>' . esc_html( $field['label'] ?? '' ) . '</label></th>';
      echo '<td>';

      if ( isset( $field['type'] ) && $field['type'] === 'repeater' ) {
        $this->render_repeater_field( $meta_key, $value, $field['sub_fields'] ?? [] );
      } else {
        $this->render_single_field( $meta_key, $field, $value );
      }

      if ( ! empty( $field['desc'] ) ) {
        echo '<p class="description">' . esc_html( $field['desc'] ) . '</p>';
      }
      echo '</td></tr>';
    }
    echo '</tbody></table>';
  }

  /**
   * 通常フィールドの描画
   */
  private function render_single_field( $name, $field, $value ) {
    $type = $field['type'] ?? 'text';
    $id   = esc_attr( $name . '_' . uniqid() );

    switch ( $type ) {
      case 'textarea':
        echo '<textarea name="' . esc_attr( $name ) . '" id="' . $id . '" rows="4" class="large-text">' . esc_textarea( $value ) . '</textarea>';
        break;
      case 'select':
        echo '<select name="' . esc_attr( $name ) . '" id="' . $id . '">';
        foreach ( ($field['options'] ?? []) as $opt_val => $opt_label ) {
          $selected = selected( $value, $opt_val, false );
          echo '<option value="' . esc_attr( $opt_val ) . '" ' . $selected . '>' . esc_html( $opt_label ) . '</option>';
        }
        echo '</select>';
        break;
      case 'text':
      default:
        echo '<input type="text" name="' . esc_attr( $name ) . '" id="' . $id . '" value="' . esc_attr( $value ) . '" class="regular-text">';
        break;
    }
  }

  /**
   * リピーターフィールドの描画
   */
  private function render_repeater_field( $parent_key, $values, $sub_fields ) {
    if ( ! is_array( $values ) ) $values = [];
    if ( empty( $values ) ) $values = [ [] ];

    echo '<div class="ncf-repeater-wrapper" data-parent="' . esc_attr( $parent_key ) . '">';
    
    // 既存データのループ
    foreach ( $values as $index => $row_data ) {
      echo '<div class="ncf-repeater-row" style="background:#f9f9f9; padding:10px; margin-bottom:10px; border:1px solid #ddd;">';
      foreach ( $sub_fields as $sub ) {
        $sub_key = $sub['key'];
        $input_name = $parent_key . '[' . $index . '][' . $sub_key . ']';
        $sub_val    = $row_data[ $sub_key ] ?? '';
        
        echo '<div style="margin-bottom:5px;">';
        echo '<label style="display:inline-block; width:100px; font-weight:bold;">' . esc_html( $sub['label'] ) . '</label>';
        $this->render_single_field( $input_name, $sub, $sub_val );
        echo '</div>';
      }
      echo '<button type="button" class="button ncf-remove-row">削除</button>';
      echo '</div>';
    }
    
    // 新規追加用のテンプレート（非表示）
    echo '<div class="ncf-repeater-template" style="display:none;">';
    echo '<div class="ncf-repeater-row" style="background:#f9f9f9; padding:10px; margin-bottom:10px; border:1px solid #ddd;">';
    foreach ( $sub_fields as $sub ) {
      $input_name = $parent_key . '[{index}][' . $sub['key'] . ']';
      echo '<div style="margin-bottom:5px;">';
      echo '<label style="display:inline-block; width:100px; font-weight:bold;">' . esc_html( $sub['label'] ) . '</label>';
      $this->render_single_field( $input_name, $sub, '' );
      echo '</div>';
    }
    echo '<button type="button" class="button ncf-remove-row">削除</button>';
    echo '</div></div>';

    echo '<button type="button" class="button button-primary ncf-add-row">行を追加</button>';
    echo '</div>';
  }

  /**
   * データ保存
   */
  public function save_meta_data( $post_id ) {
    if ( ! isset( $_POST[ $this->nonce . '_field' ] ) || ! wp_verify_nonce( $_POST[ $this->nonce . '_field' ], $this->nonce ) ) {
      return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $configs = apply_filters( 'ncf_register_fields', [] );
    
    foreach ( $configs as $box ) {
      if ( empty( $box['fields'] ) ) continue;

      foreach ( $box['fields'] as $field ) {
        $key      = $field['key'];
        $meta_key = $this->prefix . $key;

        if ( isset( $_POST[ $meta_key ] ) ) {
          $data = $_POST[ $meta_key ];
          
          if ( $field['type'] === 'repeater' && is_array( $data ) ) {
            $clean_data = [];
            foreach ( $data as $row ) {
              if ( is_array( $row ) ) {
                $clean_row = [];
                foreach ( $row as $sub_key => $sub_val ) {
                  $clean_row[ $sub_key ] = sanitize_text_field( $sub_val );
                }
                $clean_data[] = $clean_row;
              }
            }
            update_post_meta( $post_id, $meta_key, $clean_data );
            
          } else {
            $sanitized = ( $field['type'] === 'textarea' ) ? sanitize_textarea_field( $data ) : sanitize_text_field( $data );
            update_post_meta( $post_id, $meta_key, $sanitized );
          }
        }
      }
    }
  }
}

new Custom_Fields();