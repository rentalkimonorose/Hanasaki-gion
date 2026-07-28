<?php
/**
 * WordPress の基本設定
 *
 * このファイルは、MySQL、テーブル接頭辞、秘密鍵、ABSPATH の設定を含みます。
 * より詳しい情報は {@link http://wpdocs.sourceforge.jp/wp-config.php_%E3%81%AE%E7%B7%A8%E9%9B%86
 * wp-config.php の編集} を参照してください。MySQL の設定情報はホスティング先より入手できます。
 *
 * このファイルはインストール時に wp-config.php 作成ウィザードが利用します。
 * ウィザードを介さず、このファイルを "wp-config.php" という名前でコピーして直接編集し値を
 * 入力してもかまいません。
 *
 * @package WordPress
 */

// 注意:
// Windows の "メモ帳" でこのファイルを編集しないでください !
// 問題なく使えるテキストエディタ
// (http://wpdocs.sourceforge.jp/Codex:%E8%AB%87%E8%A9%B1%E5%AE%A4 参照)
// を使用し、必ず UTF-8 の BOM なし (UTF-8N) で保存してください。

// ** MySQL 設定 - この情報はホスティング先から入手してください。 ** //
/** WordPress のためのデータベース名 */
define('DB_NAME', 'seeds_ghanasaki');

/** MySQL データベースのユーザー名 */
define('DB_USER', 'seeds_ghanasaki');

/** MySQL データベースのパスワード */
define('DB_PASSWORD', 'Eugj67fhsg');

/** MySQL のホスト名 */
define('DB_HOST', 'localhost');

/** データベースのテーブルを作成する際のデータベースの文字セット */
define('DB_CHARSET', 'utf8');

/** データベースの照合順序 (ほとんどの場合変更する必要はありません) */
define('DB_COLLATE', '');

/**#@+
 * 認証用ユニークキー
 *
 * それぞれを異なるユニーク (一意) な文字列に変更してください。
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org の秘密鍵サービス} で自動生成することもできます。
 * 後でいつでも変更して、既存のすべての cookie を無効にできます。これにより、すべてのユーザーを強制的に再ログインさせることになります。
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         '+~K@|@-y93C|[d|67:1p:GGuZUL-GK)A`L|`jNJN#:dg9D1X`%*4{VYDedaT,|lp');
define('SECURE_AUTH_KEY',  'F|F}[JXU,=(weY|*[mY`h|CzbnSzo7yonn_To?Wk,_<YiBO6rJ~MUPYPQdtjEbH(');
define('LOGGED_IN_KEY',    'r<C1$o zIq/!-|}zN~#;AC{%k=~]#|Av_;Yp)&1s/0b>3!h6Pfo<! =GgU.f#os6');
define('NONCE_KEY',        'BZJp0`-3t4rzF_JT_>25->d|?k0g*m%5KAP}0#ak-A%qp.zq>z>OObDl+HTxnw6y');
define('AUTH_SALT',        'z#]7*/1tIF&(P0lZmey!_f>O}C!:}OTF{!Y-q4c6dsJ*Q)?%jmWd?vZqfM8s*@z|');
define('SECURE_AUTH_SALT', 'FEJmBm->9DwiF7V20O|XKu||p-%Pm-zW7GC|=H]ks|`~+II5v~B0Spp269s-VW^4');
define('LOGGED_IN_SALT',   's=W=r7Pi2SzZ@Ef_5gd0/<HKWqmCjMrCgZ+j?(csP6If!g1V{z0jjManBJ*St6u-');
define('NONCE_SALT',       'g61v|O-[%m?5$rK=-HT(B@1wC24zfn>#jM@G?iDM#S_K2a|D(hg*gp1n|F.-P~;F');

/**#@-*/

/**
 * WordPress データベーステーブルの接頭辞
 *
 * それぞれにユニーク (一意) な接頭辞を与えることで一つのデータベースに複数の WordPress を
 * インストールすることができます。半角英数字と下線のみを使用してください。
 */
$table_prefix  = 'hg_';

/**
 * 開発者へ: WordPress デバッグモード
 *
 * この値を true にすると、開発中に注意 (notice) を表示します。
 * テーマおよびプラグインの開発者には、その開発環境においてこの WP_DEBUG を使用することを強く推奨します。
 */
define('WP_DEBUG', false);

/* 編集が必要なのはここまでです ! WordPress でブログをお楽しみください。 */

//リビジョン最大保存件数指定
//http://on-ze.com/archives/2545
define('WP_POST_REVISIONS', 3);

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');

//全ての自動更新を無効化
//define( 'AUTOMATIC_UPDATER_DISABLED', true );

//管理画面からのファイル編集無効化
//http://shared-blog.kddi-web.com/webinfo/211
define('DISALLOW_FILE_EDIT', true);
