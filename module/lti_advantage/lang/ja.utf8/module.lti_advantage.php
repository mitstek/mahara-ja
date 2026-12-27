<?php
/**
 *
 * @package    mahara
 * @subpackage lang (Japanese)
 * @translator Mitsuhiro Yoshida (https://mitstek.com/)
 * @started    2008-01-19 11:25:00 UTC
 * @updated    2026-12-22 18:38:29 UTC
 * @license    https://www.gnu.org/licenses/gpl-3.0.html GNU GPL version 3 or later
 * @copyright  For copyright information on Mahara, please see the README file distributed with this software.
 *
 */

defined('INTERNAL') || die();

$string['ltiserviceexists'] = 'LTI Advantageサービスグループ登録済み';
$string['maharaltiadvantage'] = 'LTI Advantage';
$string['short_name'] = '省略名';
$string['webservice_oauth_server.display_name_help'] = '<h1>省略名</h1><p>「現在の提出」テーブルの「提出先」カラムに表示される最大半角30文字の省略名です。</p>';
$string['short_namecannotbeempty'] = '省略名は空白にできません。';
$string['issuer'] = 'イシュア';
$string['webservice_oauth_server.issuer_help'] = '<h1>イシュア</h1>
<p>リクエストの<code>iss</code>フィールドの値です。この値に関して、あなたのLTI Advantageプラットフォームのドキュメントをご覧ください。</p>';
$string['client_id'] = 'クライアントID';
$string['platform_login_auth_endpoint'] = 'OpenID Connect認証エンドポイント';
$string['platformvendorkeytitle'] = 'プラットフォームベンダ';
$string['webservice_oauth_server.platformvendorkey_help'] = '<h1>プラットフォームベンダ</h1>
<p>プラットフォームベンダキーはLTI Advantageリクエストのセッションデータを識別およびリクエストする人を識別するために使用されます。これはプラットフォームベンダ固有の一意のURLのようなキーです。</p>
<p>例に関して、<a href="https://www.imsglobal.org/spec/lti/v1p3/#examplelinkrequest" rel="nofollow" target="_blank">LTI Advantageドキュメンテーション</a>をご覧ください。この例ではキーは「<code>http://www.ExamplePlatformVendor.com/session</code>」です。</p>
<p>正しい値に関して、あなたのプラットフォームドキュメンテーションをご覧ください。あなたのベンダがリストにない場合、「その他」を選択してプラットフォームから提供された値を入力してください。</p>';
$string['platformvendorkeyoptionnone'] = 'プラットフォームを選択する';
$string['platformvendorkeyoptionbrightspace'] = 'Brightspace';
$string['platformvendorkeycannotbeempty'] = 'プラットフォームベンダを選択または入力してください。';
$string['platformvendorissnotfound'] = 'プラットフォームは返却データ内に「iss」を送信していません。キーがありません。';
$string['platformvendorkeyinvalid'] = 'リクエスト内にプラットフォームベンダキーは見つかりませんでした。返されたリクエスト内のキーは次のとおりです: %s';
$string['platformvendorkeynotfound'] = 'プラットフォームからの「iss」(%s) には「lti_advantage_registration」データベーステーブル内で合致する「イシュア」がありません。';
$string['productfamilycodeunknown'] = 'プラットフォームプロダクトファミリコード「 %s 」はMaharaに認識されていません。';
$string['platform_service_auth_endpoint'] = 'プラットフォームOAuth2アクセストークンURL';
$string['platform_jwks_endpoint'] = 'プラットフォームキーセットURL';
$string['platform_auth_provider'] = 'プラットフォームOAuth2オーディエンス';
$string['deployment_id'] = 'デプロイメントID';
$string['oauth2'] = 'OAuth2';
$string['nullprivatecert'] = '秘密鍵を生成または保存できませんでした。';
$string['nullpubliccert'] = '公開証明書を生成または保存できませんでした。';
$string['groupname'] = '%s';
$string['usercreationupdate'] = 'まもなくグループメンバが更新されます。数分後、戻ってきてください。';
$string['domain'] = 'ドメイン';
$string['redirecturl'] = 'リダイレクトURL';
$string['openidconnectlogin'] = 'OpenID ConnectログインURL';
$string['keyset'] = 'キーセットURL';
$string['deployments'] = 'デプロイメント';
$string['deploymentsdesc'] = 'LTIプラットフォームのデプロイメントIDです。';
$string['issueralreadyinuseforinstitution'] = 'イシュアは別の接続でインスティテューション「 %s 」に対して既に設定されています。';
$string['deploymentidcannotbesame'] = '両方のデプロイメントIDフィールドを同一にできません。';
$string['deployment1_idalreadyinuse'] = 'この基本起動デプロイメントIDはすでに使用されています。';
$string['deployment2_idalreadyinuse'] = 'このNRPSデプロイメントIDはすでに使用されています。';
$string['deployment3_idalreadyinuse'] = 'このDeep LinkデプロイメントIDはすでに使用されています。';
$string['deployment1_title'] = '主デプロイメントID';
$string['deployment1_help'] = '<h1>主デプロイメントID</h1><p>あなたのプラットフォームにデプロイメントIDが1つしかない場合、このフィールドを使用してください。</p>';
$string['deployment2_title'] = '追加デプロイメントID1';
$string['deployment3_title'] = '追加デプロイメントID2';
$string['deployment2_help'] = '<h1>追加デプロイメントID</h1><p>必要に応じて追加デプロイメントIDを追加してください。例えば個別のNRPSまたはディープリンクのデプロイメントの場合です。</p>';
$string['deployment3_help'] = '<h1>追加デプロイメントID</h1><p>必要に応じて追加デプロイメントIDを追加してください。例えば個別のNRPSまたはディープリンクのデプロイメントの場合です。</p>';
$string['deeplinkportfoliostitle'] = 'ポートフォリオ';
$string['deeplinknoportfolios'] = 'あなたにはポートフォリオがありません。';
$string['confirmareyousure'] = '本当によろしいですか?';
$string['confirmwarning2'] = 'あなたが「<span class="title" id="submissionTitle">ページ</span>」を送信した場合、コピーが作成されて評価のために送信されます。あなたはオリジナルのポートフォリオの編集を継続できます。しかし、あなたはリリースされるまで送信済みのコピーは編集できません。続けてもよろしいですか?';
$string['confirmbtntxtconfirm'] = '確認';
$string['confirmbtntxtcancel'] = 'キャンセル';
$string['oauthconfigoptions.parentauth_help'] = '<h1>親認証方法</h1>
<p>親認証方法を設定してLTIおよび該当の方法の両方から人がログインできるようにします。</p><p>あなたが設定しない場合、人はLTI経由でのみログインできます。</p>';
