<?php
add_filter( 'ncf_register_fields', function( $configs ) {

  $configs['staff_list'] = [
    'title'  => 'スタッフ紹介',
    'fields' => [
      // ここからリピーター定義
      [
        'key'        => 'members',     // 保存キー: ncf_members
        'label'      => 'メンバー一覧',
        'type'       => 'repeater',    // タイプを repeater にする
        'sub_fields' => [              // 中身のフィールド定義
          [
            'key'   => 'name',
            'label' => '名前',
            'type'  => 'text',
          ],
          [
            'key'     => 'role',
            'label'   => '役職',
            'type'    => 'select',
            'options' => [
              'director' => 'ディレクター',
              'designer' => 'デザイナー',
              'engineer' => 'エンジニア',
            ],
          ],
        ],
      ],
      // リピーターここまで
    ],
  ];

  $configs['product_info'] = [
    'title'  => '商品情報',       // 管理画面に表示される枠のタイトル
    'screen' => 'post',         // 表示する場所 (post, page, カスタム投稿タイプ名)
    'fields' => [               // 必要なフィールドを配列で列挙
      [
        'key'   => 'price',     // データを保存するキー (内部で ncf_price になります)
        'label' => '価格',
        'type'  => 'text',
      ],
      [
        'key'   => 'memo',
        'label' => '備考',
        'type'  => 'textarea',
      ],
      [
        'key'     => 'status',
        'label'   => '公開状態',
        'type'    => 'select',
        'options' => [          // セレクトボックスの選択肢
          'public'  => '公開中',
          'private' => '非公開',
        ],
      ],
    ],
  ];

  return $configs;
});