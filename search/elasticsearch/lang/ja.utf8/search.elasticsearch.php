<?php
/**
 *
 * @package    mahara
 * @subpackage lang (Japanese)
 * @translator Mitsuhiro Yoshida (https://mitstek.com/)
 * @started    2008-01-19 11:25:00 UTC
 * @updated    2026-12-22 19:35:40 UTC
 * @license    https://www.gnu.org/licenses/gpl-3.0.html GNU GPL version 3 or later
 * @copyright  For copyright information on Mahara, please see the README file distributed with this software.
 *
 */

defined('INTERNAL') || die();

$string['admin'] = '管理者';
$string['all'] = 'すべて';
$string['analyzer'] = 'Elasticsearchアナライザ';
$string['analyzerdescription'] = '使用するElasticsearchアナライザクラスです。デフォルトはmahara_analyzerです。';
$string['artefacttypedescription'] = 'あなたがインデックスに含めたいアーティファクトタイプをチェックしてください。階層定義されたアーティファクトタイプのみ有効です。あなたの変更を反映させるにはキュー内のアーティファクトをリセットしてください。';
$string['artefacttypelegend'] = 'アーティファクトタイプ';
$string['artefacttypemapdescription'] = 'それぞれのアーティファクトタイプの階層を「|」で区切って入力してください (1行あたり1アーティファクト)。';
$string['artefacttypemaplegend'] = 'アーティファクトタイプ階層';
$string['atoz'] = 'A -> Z';
$string['blog'] = '日誌';
$string['blogpost'] = '日誌エントリ';
$string['bypassindexname'] = 'バイパスインデックス';
$string['bypassindexnamedescription'] = '設定された場合、Maharaはメインインデックス名の代わりにこのインデックス名にインデックスデータを読み込みます (任意)。';
$string['clusterstatus'] = 'Elasticsearchクラスタに問題があります。ステータスは「 %s 」です。未割り当てのシャードは「 %s 」です。';
$string['collection'] = 'コレクション';
$string['confignotset'] = '(未設定)';
$string['contains'] = '含む';
$string['createdby1'] = '作成者: <a href="%s">%s</a>';
$string['createdbyanon'] = '作成者 (作成者名秘匿)';
$string['cronlimit'] = 'cronレコード制限';
$string['cronlimitdescription'] = 'それぞれのcron実行に関してキューからElasticsearchサーバに渡される最大レコード数です (無制限の場合、空白またはゼロにしてください)。';
$string['dateoldestfirst'] = '日付 (古い順)';
$string['daterecentfirst'] = '日付 (新しい順)';
$string['deleted'] = '削除済み';
$string['deletedforumpost'] = '削除済みフォーラム投稿';
$string['deletedgroup'] = '削除済みグループ';
$string['document'] = 'ドキュメント';
$string['elasticsearchtooold'] = 'あなたのElasticsearchのバージョン %s は古過ぎます。%s またはそれ以上を必要とします。';
$string['filterresultsby'] = '結果をフィルタする';
$string['forum'] = 'フォーラム';
$string['forumpost'] = 'フォーラム投稿';
$string['forumpostedbylabel'] = '投稿者:';
$string['forumpostedby'] = '%s - %s';
$string['forumtopic'] = 'フォーラムトピック';
$string['Group'] = 'グループ';
$string['host'] = 'ホスト';
$string['hostdescription'] = 'Elasticsearchサーバのホスト名です。デフォルトは「127.0.0.1」です。';
$string['html'] = 'テキスト';
$string['indexingusername'] = '認証書き込みユーザ名';
$string['indexingusernamedescription'] = 'インデックスから読み込むユーザ名と異なる場合、インデックス書きみ時にHTTP基本認証でElasticsearchに渡すユーザ名です (任意)。';
$string['indexingpassword'] = '認証書き込みパスワード';
$string['indexingpassworddescription'] = 'インデックスから読み込むパスワードと異なる場合、インデックス書きみ時にHTTP基本認証でElasticsearchに渡すパスワードです (任意)。';
$string['indexingrunning'] = 'インデックス化cronジョブが動作しています。数分後、再度お試しください。';
$string['indexname'] = 'インデックス名';
$string['indexnamedescription'] = 'Elasticsearchインデックス名です。デフォルトは「mahara」です。';
$string['indexstatusok'] = '現在のインデックス「 %s 」のステータスは「 グリーン 」です。Elasticsearchは動作しています。';
$string['indexstatusbad'] = '現在のインデックス「 %s 」のステータスは「 %s 」です。修正する必要があります。';
$string['indexstatusunknown'] = '現在のインデックス「 %s 」のステータスはHTTPレスポンス「 %s 」のため不明です。';
$string['license'] = 'ライセンス';
$string['Media'] = 'メディア';
$string['newindextype'] = 'あなたのElasticsearch設定に新しいインデックスタイプ「 %s 」が追加されました。これが適用されるためにはあなたのサイトを再インデックス化する必要があります。';
$string['newversion'] = '新しいElasticsearch PHPバージョン %s がMaharaに追加されました。これはElasticsearchサーバ %s またはそれ以上と互換性があります。これを適用するにはあなたのサイトを再インデックス化する必要があります。';
$string['none'] = 'なし';
$string['noticeenabled'] = '現在、Elasticsearchプラグインは有効にされています。Elasticsearchプラグインを無効にするには<a href="%s">検索設定</a>で選択解除してください。';
$string['noticenotactive'] = 'ホスト: %s およびポート %s のElasticsearchサーバにアクセスできません。動作しているか確認してください。';
$string['noticenotenabled'] = '現在、Elasticsearchプラグインは有効にされていません。Elasticsearchプラグインを有効にするには<a href="%s">検索設定</a>で選択してください。';
$string['ownedbygroup1'] = '作成グループ: <a href="%s">%s</a>';
$string['owner'] = 'オーナ';
$string['page'] = 'ページ';
$string['pages'] = 'ページ';
$string['pagetitle'] = '検索';
$string['password'] = '認証パスワード';
$string['passworddescription'] = '(任意) HTTP基本認証でElasticsearchに渡すパスワードです。';
$string['passwordlength'] = '(パスワード長: %s)';
$string['person'] = '人';
$string['port'] = 'Elasticsearchポート';
$string['portdescription'] = 'Elasticsearchが使用するポートです。デフォルトは「9200」です。';
$string['Portfolio'] = 'ポートフォリオ';
$string['record'] = 'レコード';
$string['records'] = 'レコード';
$string['nrecords'] = '%s レコード';
$string['relevance'] = '関連性';
$string['replicashards'] = 'レプリカシャード';
$string['replicashardsdescription'] = '作成されるシャードのコピー数です。注意: 1ノードのみの場合、レプリカに「0」を設定してください。';
$string['reset'] = 'リセット';
$string['resetallindexes1'] = 'すべてのインデックスをリセットする';
$string['resetdescription'] = 'このテーブルではElasticsearchサーバに送信するため現在キューに入れられているそれぞれのタイプのレコード数を表示しています。アイテムは検索プラグインのcronタスクが実行されるたび (5分ごと) にElasticsearchサーバに送信されます。検索インデックスをリセット、すべてのレコードを削除、そしてレコードを再度キューに入れるには下のボタンをクリックしてください。';
$string['resetlegend'] = 'インデックスリセット';
$string['resume'] = 'レジュメ';
$string['scheme'] = 'スキーマ';
$string['schemedescription'] = 'Elasticsearchサーバのスキーマです。デフォルトは「http」です。';
$string['searchpagetitle'] = '人およびコンテンツを検索する';
$string['servererror'] = 'サーバへの接続に問題が発生しました: %s';
$string['shards'] = 'シャード';
$string['shardsdescription'] = '作成されるインデックスの個数 (シャード) です。';
$string['sortby'] = '並べ替え';
$string['tags'] = 'タグ';
$string['tagsonly'] = 'タグのみ';
$string['Text'] = 'テキスト';
$string['types'] = 'Elasticsearchタイプ';
$string['typesdescription'] = 'インデックス化するカンマ区切りのエレメント一覧です。デフォルトは次のとおりです: usr,interaction_instance,interaction_forum_post,group,view,artefact';
$string['usedonpage'] = '使用ページ';
$string['usedonpages'] = '使用ページ';
$string['username'] = '認証ユーザ名';
$string['usernamedescription'] = 'HTTP基本認証でElasticsearchに渡すユーザ名です (任意)。';
$string['Users'] = '人';
$string['wallpost'] = 'ウォール投稿';
$string['xsearchresults'] = '検索結果: %s';
$string['xsearchresultsfory'] = '検索結果: %s / 検索キーワード: %s';
$string['ztoa'] = 'Z -> A';
$string['analyzer_help'] = '<h1>Elasticsearchアナライザ</h1>
<p>Elasticsearchアナライザは検索データベースの分析プロセスを実行します。</p>
<p>Maharaは組み込みの<strong>mahara_analyzer</strong>を使用します。</p>
<p>あなたが別のアナライザを使用したい場合、<a href="https://www.elastic.co/guide/en/elasticsearch/reference/8.4/analysis-custom-analyzer.html">Elasticsearchインストラクションをご覧ください</a>。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p>
<p><code>&dollar;cfg->plugin_search_elasticsearch_analyzer</code>。</p> 
<p>あなたが何をしているのか理解していない限り、デフォルトの「mahara_analyzer」を変更しないことをお勧めします。</p>';
$string['bypassindexname_help'] = '<h1>バイパスインデックス名</h1>
<p>ほとんどの場合、この設定は空白のままにしておく必要があります。</p>
<p>この設定が入力されている場合、Maharaは新しいインデックスデータをこの名称のElasticsearchインデックスに読み込みますが、引き続き「インデックス名」フィールドに格納されているElasticsearchインデックスから検索結果を取得します。</p>
<p>サイト全体を新しいインデックスに再インデックス化したいものの、再インデックス化が完了するまで現在の検索機能を停止したくない場合、このフィールドを使用して再インデックス化cronを新しいインデックスに指定した上で検索機能は引き続き古いインデックスを使用するようにできます。</p>
<p>キューが空になった後、このインデックス名をconfig.phpの<code>&dollar;cfg->plugin_search_elasticsearch_indexname</code>変数にコピーしてください。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p>
<p><code>&dollar;cfg->plugin_search_elasticsearch_bypassindexname</code></p>';
$string['host_help'] = '<h1>Elasticsearchホスト</h1>
<p>Elasticsearchサーバのホスト名またはIPアドレスです。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p>
<p><code>&dollar;cfg->plugin_search_elasticsearch_host</code></p>';
$string['indexingpassword_help'] = '<h1>インデックス書き込み用認証パスワード</h1>
<p>Elasticsearchサーバがインデックスへの書き込みに別の認証情報を必要とする場合、ここにパスワードを入力してください。Elasticsearchはネイティブで認証を提供していないことに留意してください。これにはSearch Guard等のプラグインまたはプロクシが必要です。</p>
<p>この設定はウェブインタフェースからは変更できません。次を使用してconfig.phpで設定してください:</p>
<p><code>$cfg->plugin_search_elasticsearch_indexingpassword</code></p>';
$string['indexingusername_help'] = '<h1>インデックス書き込みのための認証ユーザ名</h1>
<p>Elasticsearchサーバがインデックスに書き込むために別のHTTP基本認証ユーザ名およびパスワードを必要とする場合、ここで<strong>indexingusername</strong>を指定できます。<strong>注意:</strong> Elasticsearchコアソフトウェア自体はユーザ名またはパスワードの機能を提供していませんが、Search Guard等のプラグインを使用するか、プロクシ経由でアクセスしてこの機能を実現できます。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p>
<p><code>&dollar;cfg->plugin_search_elasticsearch_indexingusername</code></p>';
$string['indexname_help'] = '<h1>インデックス名</h1>
<p>これはサイトの検索機能で使用されるElasticsearchインデックスの名称です。同じElasticsearchクラスタを複数のMaharaサイトのインデックスとして使用している場合、または「バイパスインデックス」設定を使用して再インデックスした場合を除き、これをデフォルト値から変更する必要がある可能性は低いでしょう。</p>
<p>これを新しい値に変更する場合、あなたは[すべてのインデックスを保存およびリセットする]ボタンを使用して新しいインデックスの作成をトリガする必要がある場合があります。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p>
<p><code>&dollar;cfg->plugin_search_elasticsearch_indexname</code></p>';
$string['pluginconfig.password_help'] = '<h1>認証パスワード</h1>
<p>あなたのElasticsearchサーバへのアクセスにHTTP基本認証のユーザ名およびパスワードが必要な場合、ここで<strong>パスワード</strong>を入力できます。<strong>注意:</strong> Elasticsearchコアソフトウェア自体はユーザ名およびパスワードの機能を提供していませんが、Search Guard等のプラグインを使用するか、プロクシ経由でアクセスしてこの機能を実現できます。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p>
<p><code>&dollar;cfg->plugin_search_elasticsearch_password</code>。</p>';
$string['port_help'] = '<h1>Elasticsearchポート</h1>
<p>Elasticsearchサーバにアクセスするためのポートナンバです。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p>
<p><code>&dollar;cfg->plugin_search_elasticsearch_port</code></p>';
$string['scheme_help'] = '<h1>Elasticsearchスキーム</h1>
<p>Elasticsearchサーバのスキームです。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p>
<p><code>&dollar;cfg->plugin_search_elasticsearch_scheme</code></p>';
$string['types_help'] = '<h1>Elasticsearch検索タイプ</h1>
<p>これはインデックス化する要素のカンマ区切りリストです。これらはsearch/elasticsearch/typeの下にあるElasticsearchTypeサブクラスと一致する必要があります。</p>
<p>あなたが新しい検索タイプを実装した場合、または特定の検索タイプを無効にしたい場合を除き、これを変更する必要はありません。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p>
<p><code>&dollar;cfg->plugin_search_elasticsearch_types</code></p>';
$string['pluginconfig.username_help'] = '<h1>認証用ユーザ名</h1>
<p>ElasticsearchサーバへのアクセスにHTTP基本認証のユーザ名およびパスワードが必要な場合、ここで<strong>ユーザ名</strong>を入力できます。<strong>注意:</strong> Elasticsearchコアソフトウェア自体はユーザ名およびパスワードの機能を提供していませんが、Search Guard等のプラグインを使用するか、プロクシ経由でアクセスしてこの機能を実現できます。</p>
<p>この設定はウェブインタフェースからは変更できません。あなたのconfig.phpファイルの次の設定変数に値を設定して変更できます:</p><p><code>&dollar;cfg->plugin_search_elasticsearch_username</code></p>';
