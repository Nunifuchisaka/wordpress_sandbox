<?php
add_filter( 'ncf_register_fields', function( $configs ) {

  // ラジオボタン定義
  $common_radio = [
    'key'     => 'choice_radio',
    'label'   => '優先度',
    'type'    => 'radio',
    'options' => [ 'high' => '高', 'low' => '低' ],
  ];

  // チェックボックス定義
  $common_check = [
    'key'     => 'choice_check',
    'label'   => 'オプション',
    'type'    => 'checkbox',
    'options' => [ 'wifi' => 'Wi-Fi', 'parking' => '駐車場' ],
  ];

  $configs['all_fields_test'] = [
    'title'  => 'NCF 全機能テスト (画像対応)',
    'screen' => 'post',
    'fields' => [
      
      // ▼ 画像フィールド
      [
        'key'   => 'main_visual',
        'label' => 'メイン画像 (Image)',
        'type'  => 'image',
        'desc'  => 'トップに表示する画像を選択してください',
      ],

      // テキスト
      [ 'key' => 'test_text', 'label' => 'テキスト', 'type' => 'text' ],
      
      // テキストエリア
      [ 'key' => 'test_area', 'label' => 'テキストエリア', 'type' => 'textarea' ],

      // セレクト
      [
        'key'     => 'test_select',
        'label'   => 'セレクト',
        'type'    => 'select',
        'options' => [ ''=>'-', 'a'=>'Aプラン', 'b'=>'Bプラン' ],
      ],

      $common_radio,
      $common_check,

      // リピーター
      [
        'key'        => 'test_repeater',
        'label'      => 'リピーター (画像もOK)',
        'type'       => 'repeater',
        'sub_fields' => [
          [ 'key' => 'sub_name', 'label' => '名前', 'type' => 'text' ],
          // ▼ リピーター内の画像フィールド
          [ 'key' => 'sub_img',  'label' => '顔写真', 'type' => 'image' ],
        ],
      ],
    ],
  ];

  return $configs;
});