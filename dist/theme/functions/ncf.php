<?php
add_filter( 'ncf_register_fields', function( $configs ) {

  // --------------------------------------------------
  // 1. 変数定義（使い回し用）
  // --------------------------------------------------
  
  // ラジオボタン定義
  $common_radio = [
    'key'     => 'choice_radio',
    'label'   => '優先度 (Radio)',
    'type'    => 'radio',
    'options' => [
      'high'   => '高 (High)',
      'medium' => '中 (Medium)',
      'low'    => '低 (Low)',
    ],
  ];

  // チェックボックス定義
  $common_check = [
    'key'     => 'choice_check',
    'label'   => '必要なもの (Checkbox)',
    'type'    => 'checkbox',
    'options' => [
      'wifi'    => 'Wi-Fi',
      'power'   => '電源',
      'parking' => '駐車場',
    ],
    'desc'    => '複数選択可能です',
  ];

  // --------------------------------------------------
  // 2. メタボックス定義
  // --------------------------------------------------

  $configs['all_fields_test'] = [
    'title'  => 'NCF 全機能テスト',
    'screen' => 'post',
    'fields' => [
      
      // テキスト
      [ 'key' => 'test_text', 'label' => 'テキスト', 'type' => 'text' ],
      
      // テキストエリア
      [ 'key' => 'test_area', 'label' => 'テキストエリア', 'type' => 'textarea' ],

      // セレクトボックス
      [
        'key'     => 'test_select',
        'label'   => 'セレクト',
        'type'    => 'select',
        'options' => [ ''=>'-', 'a'=>'Aプラン', 'b'=>'Bプラン' ],
      ],

      // ラジオボタン (変数利用)
      $common_radio,

      // チェックボックス (変数利用)
      $common_check,

      // リピーター
      [
        'key'        => 'test_repeater',
        'label'      => '複雑なリピーター',
        'type'       => 'repeater',
        'sub_fields' => [
          [ 'key' => 'sub_name', 'label' => '名前', 'type' => 'text' ],
          $common_radio, // リピーター内でラジオ
          $common_check, // リピーター内でチェックボックス
        ],
      ],
    ],
  ];

  return $configs;
});