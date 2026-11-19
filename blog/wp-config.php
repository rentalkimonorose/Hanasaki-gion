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
define('AUTH_KEY',         'B_A5k$C,H+74w=:V|-n7l5%2H_2aBQx-WW@|(V!?/LUm5`{(,cvQ_:7Tj0w:D?VK');
define('SECURE_AUTH_KEY',  'i];yvbSwXfi?/f^~hq8E+AQZN$8$Ue[Eee&KN|u7dLcW8`8Phuj8,UAbdnd-ZBUX');
define('LOGGED_IN_KEY',    'XomZA~-^IlN2_[;!XzQW5[K6a]Df|:*vxUp&6?E$$QLG0[7DRa&G tXqRpT6&iL0');
define('NONCE_KEY',        'qcU%3<w7$VF|dxbmfNa--9Rjjo_bEb+W@a<io7<A XF%IT,;J?$mc{-x={VD cs4');
define('AUTH_SALT',        'yGukux[[foyGq<}>f;E}3|kStPJ|7caMq8S!kDKc(6;dTcMNoMaVKok<8)X$xGs^');
define('SECURE_AUTH_SALT', 'BP(ET=[D$6#|583vPQsq-Y{vL-Pse#DDgkY151uNEE.>R6c;rL8iyH(-`.t;[97m');
define('LOGGED_IN_SALT',   'K|U&sRTC}4z<zTIbT!D-%hTV6|B}Sv P4t^b?Nx1)AC+ef,pceN}3%D`^}H^#I.%');
define('NONCE_SALT',       'P2FTr.7FrY y{e)Pd/&8Z/Z9de#AD||p;}^U2c|7Z=2zPVO%Tc/:Q7PKZRdI$)EU');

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
define('WP_DEBUG_LOG', false);
define('WP_DEBUG_DISPLAY', false);

/* 編集が必要なのはここまでです ! WordPress でブログをお楽しみください。 */

//リビジョン最大保存件数指定
//http://on-ze.com/archives/2545
define('WP_POST_REVISIONS', 3);

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');

//WP本体のマイナーアップデート自動化
define('WP_AUTO_UPDATE_CORE', 'minor');

//管理画面からのファイル編集無効化
//http://shared-blog.kddi-web.com/webinfo/211
define('DISALLOW_FILE_EDIT', true);
