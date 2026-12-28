<?php
/**
 *
 * @package    mahara
 * @subpackage lang (Japanese)
 * @translator Mitsuhiro Yoshida (https://mitstek.com/)
 * @started    2008-01-19 11:25:00 UTC
 * @updated    2026-12-28 16:35:34 UTC
 * @license    https://www.gnu.org/licenses/gpl-3.0.html GNU GPL version 3 or later
 * @copyright  For copyright information on Mahara, please see the README file distributed with this software.
 *
 */

defined('INTERNAL') || die();

$string['basics'] = '基本';
$string['createview'] = 'ページを作成する';
$string['edittitle'] = 'タイトルを編集する';
$string['edittitleanddescription'] = 'タイトルおよび説明を編集する';
$string['editcontent1'] = '編集';
$string['editcontentandlayout'] = 'コンテンツおよびレイアウトを編集する';
$string['page_settings'] = 'ページ設定';
$string['editlayout'] = 'レイアウトを編集する';
$string['share'] = '共有';
$string['sharefor1'] = '共有 (ID %s)';
$string['layout'] = 'レイアウト';
$string['managesharingfor'] = '「 %s 」の共有パーミッションを管理する';
$string['managekeys'] = 'シークレットURLを管理する';
$string['managekeysfor'] = '「 %s 」のシークレットURLを管理する';
$string['sharingrulesfor'] = '「 %s 」の共有ルール';
$string['shared_with'] = '共有対象';
$string['shared'] = '共有';
$string['shared_not'] = '共有なし';
$string['next'] = '次へ';
$string['back'] = '戻る';
$string['title'] = 'ページタイトル';
$string['undo'] = '元に戻す';
$string['viewurl'] = 'ページURL';
$string['viewurldescription'] = 'あなたのページの読みやすいURLです。このフィールドの長さは半角3-100文字にしてください。';
$string['userviewurltaken'] = 'このURLはすでに取得されています。別のURLを選択してください。';
$string['description'] = 'ページ説明';
$string['settings'] = '設定';
$string['startdate'] = 'アクセス開始日時';
$string['stopdate'] = 'アクセス終了日時';
$string['skin'] = 'スキン';
$string['overrideconflict'] = '1つまたはそれ以上のパーミッションが日付のオーバーライドと衝突しています。これらのアクセスパーミッションは日付のオーバーライド外では有効ではありません。';
$string['pagepartofcollection'] = 'あなたのページはコレクション「 %s 」の一部です。あなたがこのページに設定したパーミッションはコレクション全体に適用されます。';
$string['stopdatecannotbeinpast1'] = '終了日には過去の日付を設定できません。';
$string['startdatemustbebeforestopdate'] = '開始日は終了日の前に設定してください。';
$string['newstopdatecannotbeinpast'] = '「 %s 」へのアクセス終了日には過去の日付を設定できません。';
$string['newstartdatemustbebeforestopdate'] = '「 %s 」へのアクセス開始日は終了日の前に設定してください。';
$string['unrecogniseddateformat'] = '認識できない日付フォーマット';
$string['accessurl.allowcomments_help'] = '<h1>コメントを許可する</h1><p>オーナであるあなたを含めすべての人に対してページレベルのコメントを有効または無効にします。</p>
<ul>
<li>On: アクセス権のある人は誰でもページにコメントを残せます。</li>
<li>Off: 誰もページにコメントを残せません。</li>
</ul>
<p>注意：ページ上の各アーティファクト（ファイルなど）には、独自のコメント設定があり、所有者であるあなたが個別に管理します。</p>
<p>例外: チュータは評価のために自分のグループに送信されたページに引き続きコメントできます。</p>';
$string['editaccess.allowcomments_help'] = '<h1>コメントを許可する</h1><p>人がコメントを残せるようにします。</p>';
$string['allowcomments'] = 'コメントを許可する';
$string['ownerformat'] = '氏名表示フォーマット';
$string['ownerformat_help'] = '<h1>氏名表示フォーマット</h1><p>他の人があなたのポートフォリオ閲覧時に確認できる表示名を選択してください。</p>';
$string['createtags'] = 'タグから作成する';
$string['createtags_help'] = '<h1>タグからページを作成する</h1>
タグを検索または入力してコンテンツを自動的にあなたのページに読み込みます。あなたが複数のタグを入力した場合、これらすべてのタグが付けられたコンテンツのみがページに表示されます。その後、あなたはセクションを並べ替えたり削除できます。<hr>
<h2>詳細</h2>
<p>作成されるページにはタグ付けしたコンテンツ (アーティファクトおよびセクション) が含まれます。</p>

<table>
<tr>
<th>タイプ</th>
<th>カウント</th>
<th>セクション</th>
</tr>
<tr>
<td rowspan="2" valign="top">イメージ</td>
<td>1</td>
<td valign="top">イメージ</td>
</tr>
<tr>
<td valign="top">2枚以上</td>
<td valign="top">イメージギャラリーとしてのイメージ</td>
</tr>
<tr>
<td rowspan="2" valign="top">PDF</td>
<td valign="top">1</td>
<td valign="top">PDF</td>
</tr>
<tr>
<td valign="top">2以上</td>
<td valign="top">ダウンロードするファイル</td>
</tr>
<tr>
<td valign="top">汎用ファイル</td>
<td valign="top">1以上</td>
<td>ダウンロードするファイル</td>
</tr>
<tr>
<td rowspan="2" valign="top">音声/ビデオ</td>
<td valign="top">1</td>
<td valign="top">内部メディア</td>
</tr>
<tr>
<td valign="top">2以上</td>
<td valign="top">ダウンロードするファイル</td>
</tr>
<tr>
<td valign="top">フォルダ</td>
<td valign="top">1以上</td>
<td valign="top">フォルダー</td>
</tr>
<tr>
<td valign="top">日誌</td>
<td valign="top">1件以上</td>
<td valign="top">日誌</td>
</tr>
<tr>
<td valign="top">テキスト</td>
<td valign="top">1+</td>
<td valign="top">テキスト</td>
</tr>
<tr>
<td valign="top">プラン／タスク</td>
<td valign="top">1件以上</td>
<td valign="top">プラン 例:タグ付けされたタスクを含むプラン全体</td>
</tr>
</table>
<p><strong>注記</strong>: 選択したタグは最初のセクションをページに追加するためにのみ使用されます。その後で他のコンテンツにタグを付ける場合、あなたがページに追加する必要があります。また、あなたがセクションを削除した場合、自動的に再度追加されることはありません。</p>
<p>あなたが次回に別のタグ (または同じタグを再度) 選択した場合、新しいコンテンツがページに追加されます。</p>';
$string['anonymise'] = '匿名化する';
$string['anonymise_help'] = '<h1>匿名化</h1><p>ページの作成者としてのあなたの氏名を他の人から秘匿します。希望すれば管理者およびスタッフは引き続きあなたの氏名を確認できます。</p>';
$string['Lock'] = 'ロック';
$string['Unlock'] = 'ロック解除';
$string['Locked'] = 'ロック';
$string['Unlocked'] = 'ロック解除';
$string['settings.locked_help'] = '<h1>ロック</h1><p>あなたがこのページをロックした場合、グループ管理者のみ編集できます。</p>';
$string['profileviewtitle'] = 'プロファイルページ';
$string['dashboardviewtitle'] = 'ダッシュボードページ';
$string['viewname'] = 'ページ名';
$string['templatedashboard'] = 'ダッシュボードテンプレート';
$string['templategrouphomepage'] = 'グループホームページテンプレート';
$string['templateprofile'] = 'プロファイルテンプレート';
$string['templateprogress'] = 'ポートフォリオ完了テンプレート';
$string['templateportfolio'] = 'ページテンプレート';
$string['templateportfoliotitle'] = 'タイトルなし';
$string['templateportfoliodescription1'] = '作成されるページのデフォルトレイアウトを設定します。あなたはブロックも追加できます。あなたがデフォルトページに追加したコンテンツは変更後に作成されるすべてのページに追加されることに留意してください。';
$string['templateactivity'] = '活動ページテンプレート';
$string['artefacts'] = 'アーティファクト';
$string['groupviews1'] = 'グループポートフォリオ';
$string['institutionviews'] = 'インスティテューションページ';
$string['institutionviewscollections2'] = 'インスティテューションポートフォリオ';
$string['viewdeleted'] = 'ページが削除されました。';
$string['deletethisview'] = 'このページを削除する';
$string['submitthisviewto1'] = 'このページを評価のために送信する ->';
$string['submitthiscollectionto2'] = 'このコレクションを評価のためにグループに送信する';
$string['forassessment1'] = '評価のために送信する';
$string['accessfromdate3'] = '%s 以前、誰もこのページを閲覧できません。';
$string['accessuntildate3'] = '%s 以降、誰もこのページを閲覧できません。';
$string['accessbetweendates3'] = '%s 以前または %s 以降、誰もこのページを閲覧できません。';
$string['artefactsinthisview'] = 'このページのアーティファクト';
$string['whocanseethisview'] = 'このページを閲覧できる人';
$string['pending'] = 'レビュー中のポートフォリオ';
$string['panelmenu'] = 'メニュー';
$string['view'] = 'ページ';
$string['views'] = 'ページ';
$string['nviews1'] = '%s ページ';
$string['View'] = 'ページ';
$string['Views'] = 'ページ';
$string['portfolio'] = 'ポートフォリオ';
$string['portfolios'] = 'ポートフォリオ';
$string['nportfolios'] = '%s ポートフォリオ';
$string['last_updated'] = '最終更新日時';
$string['Viewscollections1'] = 'ポートフォリオ';
$string['Viewscollections2'] = 'ポートフォリオ';
$string['viewsubmittedtogroup1'] = 'このポートフォリオは<a href="%s">%s</a>に送信されました。';
$string['viewsubmittedtogroupon1'] = 'このポートフォリオは<a href="%s">%s</a>に対して %s に送信されました。';
$string['viewsubmittedtogroupon1_no_link'] = 'このポートフォリオは %s に対して %s に送信されました。';
$string['viewsubmittedtogroupgrade'] = 'このポートフォリオは課題「 <a href="%s">%s</a> 」 (%s) に対して %s に送信されました。';
$string['viewsubmittedtohoston'] = 'このポートフォリオは %s に送信されました。';
$string['viewsubmittedtohost'] = 'このポートフォリオは評価のために送信されました。';
$string['collectionsubmittedtogroup'] = 'このコレクションは<a href="%s">%s</a>に送信されました。';
$string['collectionsubmittedtogroupon'] = 'このコレクションは<a href="%s">%s</a>に対して %s に送信されました。';
$string['collectionsubmittedtogroupgrade'] = 'このコレクションは課題「 <a href="%s">%s</a> 」 (%s) に対して %s に送信されました。';
$string['collectionsubmittedtohost'] = 'このコレクションは評価のために送信されました。';
$string['collectionsubmittedtohoston'] = 'このコレクションは %s に送信されました。';
$string['submittedpendingrelease'] = 'アーカイブ後のリリース保留中です。';
$string['submittedpendingreleasefailed'] = 'リリースがアーカイブに失敗しました。再キューするには<a href="%s">エクスポートキュー</a>に移動してください。';
$string['archivenow'] = 'ポートフォリオ「 %s 」はアーカイブ後にリリースされます。';
$string['archivefailed'] = '提出のアーカイブに失敗しました。';
$string['archivesuccess'] = '正常にアーカイブしました。';
$string['submittedstatus'] = '提出ステータス';
$string['nobodycanseethisview2'] = 'あなたのみこのページを閲覧できます。';
$string['noviews2'] = 'ポートフォリオはありません。';
$string['youhavenoviews2'] = 'あなたにはポートフォリオはありません。';
$string['youhaventcreatedanyviewsyet'] = 'あなたはまだページを作成していません。';
$string['youhavenviews'] = 'あなたには %d ページがあります。';
$string['viewsownedbygroup'] = 'このグループが所有するページ';
$string['ownedbygroup'] = 'このグループによる所有';
$string['nogroupviewsyet'] = 'このグループにはページはまだありません。';
$string['viewscollectionssharedtogroup1'] = 'このグループで共有されているポートフォリオ';
$string['viewssharedtogroup'] = 'このグループで共有されているページ';
$string['sharedtogroup'] = 'このグループでの共有';
$string['nosharedviewsyet'] = 'このグループで共有されているページはまだありません。';
$string['viewssharedtogroupbyothers'] = '他の人がこのグループと共有しているページ';
$string['sharedviews'] = '共有ページ';
$string['submissionstogroup'] = 'このグループへの送信';
$string['viewsourceportfolio1'] = 'オリジナルポートフォリオを表示する';
$string['viewsourceportfolio_full'] = 'オリジナルポートフォリオ「 %s 」を表示する';
$string['originalsubmissiondeleted'] = 'オリジナルポートフォリオ削除済み';
$string['showsubmissions'] = '送信済みポートフォリオを表示する';
$string['nosubmittedviewscollectionsyet1'] = 'このグループに送信されたポートフォリオはまだありません。';
$string['nosubmissionmembers'] = 'グループに提出がないメンバはいません。';
$string['nosubmissionsfrom'] = 'グループに送信していないメンバ';
$string['submittogroup1'] = 'このグループにポートフォリオを送信する';
$string['yoursubmissions'] = 'あなたの送信';
$string['youhavesubmitted'] = 'あなたはこのグループに <a href="%s">%s</a> を送信しました。';
$string['youhavesubmittedon'] = 'あなたはこのグループに <a href="%s">%s</a> を %s に送信しました。';
$string['listedinpages'] = 'ページ内一覧';
$string['public'] = 'パブリック';
$string['registeredusers'] = '登録済みの人';
$string['friends'] = 'フレンド';
$string['users'] = '人';
$string['friend'] = 'フレンド';
$string['group'] = 'グループ';
$string['user'] = '人';
$string['everyoneingroup'] = 'グループ内全員';
$string['nospecialrole'] = '特別ロールなし';
$string['peer'] = 'ピア';
$string['manager'] = 'マネージャ';
$string['peermanager'] = 'ピアおよびマネージャ';
$string['verifier'] = 'レビュア';
$string['addverifier'] = 'レビュアを選択する';
$string['invalidaccessroleforuser1'] = '「 %s 」の共有パーミッションが更新されましたが、正しい内部ロールがないため、「 %s 」ロールをあなたのポートフォリオ「 %s 」に対して受け取れません。あなたの管理者に連絡してその人に「 %s 」ロールを与えるための支援をご依頼ください。';
$string['token'] = 'シークレットURL';
$string['editsecreturlaccess'] = 'シークレットURLアクセスを編集する';
$string['editsecreturlaccessfor'] = 'シークレットURLアクセスを編集する (ID %s)';
$string['newsecreturl'] = '新しいシークレットURL';
$string['reallydeletesecreturl'] = '本当にこのURLを削除してもよろしいですか?';
$string['secreturldeleted'] = 'あなたのシークレットURLが削除されました。';
$string['secreturlupdated'] = 'シークレットURLが更新されました。';
$string['generatesecreturl'] = '「 %s 」の新しいシークレットURLを生成します。';
$string['secreturls'] = 'シークレットURL';
$string['secreturls_help'] = '<h1>シークレットURL</h1>
<p>シークレットトークンを設定してログインせずにポートフォリオにアクセスできるようにします。シークレットURLは検索エンジンにインデックス化されません。</p>';
$string['existingURLS'] = '既存のURL';
$string['publicaccessandsecreturlnotallowed'] = 'あなたのインスティテューションまたはサイト管理者はパブリックポートフォリオおよびシークレットURLを無効にしています。';
$string['existingsecreturlsnotavailable'] = 'ここに一覧表示されているあなたのシークレットURLは現在無効です。';
$string['existingpublicaccessnotavailable'] = 'あなたの公開されているポートフォリオにはアクセスできなくなりました。';
$string['secreturlnotallowed'] = 'あなたのインスティテューションまたはサイト管理者はパブリックポートフォリオおよびシークレットURLを無効にしています。';
$string['publicaccessnotallowed1'] = 'あなたのインスティテューションまたはサイト管理者はパブリックポートフォリオを無効にしています。';
$string['publicaccessnotallowedforprobation'] = '申し訳ございません、新しく登録された人はシークレットURLの作成を許可されていません。';
$string['copyingsecreturl'] = 'シークレットURLをクリップボードにコピーしました。';
$string['inviteusertojoingroup'] = 'この人をグループへの参加に招待する';
$string['addusertogroup'] = 'この人をグループに追加する';
$string['addedtowatchlist'] = 'このページがあなたのウォッチリストに追加されました。';
$string['attachment'] = '添付ファイル';
$string['removedfromwatchlist'] = 'このページがあなたのウォッチリストから削除されました。';
$string['addtowatchlist'] = 'ページをウォッチリストに追加する';
$string['removefromwatchlist'] = 'ページをウォッチリストから削除する';
$string['addtowatchlistartefact'] = 'ページ「 %s 」をウォッチリストに追加する';
$string['removefromwatchlistartefact'] = 'ページ「 %s 」をウォッチリストから削除する';
$string['alreadyinwatchlist'] = 'このページはすでにあなたのウォッチリストにあります。';
$string['attachedfileaddedtofolder'] = '添付ファイル「 %s 」があなたの「 %s 」フォルダに追加されました。';
$string['date'] = '日時';
$string['print'] = '印刷';
$string['viewobjectionableunmark'] = 'ページまたはその中に好ましくないコンテンツが含まれていると報告されています。好ましくないコンテンツが含まれていない場合、あなたはボタンをクリックしてこの注意を取り除いた上で他の管理者に通知できます。';
$string['viewunobjectionablesubject'] = 'ページ %s が %s により好ましくないものではないとマークされました。';
$string['viewunobjectionablebody'] = '% (%s) が %s により確認され好ましくないコンテンツは含まれていないとマークされました。';
$string['updatewatchlistfailed'] = 'ウォッチリストの更新に失敗しました。';
$string['watchlistupdated'] = 'あなたのウォッチリストが更新されました。';
$string['viewvisitcount'] = 'アクセス数: %s (%s - %s)';
$string['profilenotshared'] = 'このプロファイルへのフルアクセスは制限されています。';
$string['profileicon'] = 'プロファイル画像';
$string['Updatedon'] = '更新日時:';
$string['Createdon'] = '作成日時:';
$string['Added'] = '追加済み';
$string['sharewith_help'] = '<h1>共有</h1><p>あなたのポートフォリオを閲覧できる人、閲覧期間およびアクセス権限を設定します。</p><p>あなたは共有権限を一括設定できます。</p>';
$string['sharedbyme2'] = '私からの共有';
$string['whosharewith'] = '誰と共有しますか?';
$string['accesslist'] = 'アクセスリスト';
$string['accesslist_help'] = '<h1>アクセスリスト</h1>
<p>ポートフォリオを閲覧できる人またはグループのアクセスロール、日付およびコピーパーミッションです。</p>';
$string['defaultaccesslistmessage1'] = 'あなた以外、あなたの選択されたポートフォリオを閲覧できません。アクセス権を与えるには人を追加してください。';
$string['sharewithmygroups'] = 'マイグループと共有する';
$string['sharewithmyinstitutions'] = 'マイインスティテューションと共有する';
$string['sharewithusers'] = '人と共有する';
$string['sharedwithothers'] = '他の人と共有する';
$string['moreoptions'] = '高度なオプション';
$string['moreinstitutions'] = 'さらにインスティテューションを表示する';
$string['allviews'] = 'すべてのページ';
$string['peopleinmyinstitution'] = '「 %s 」の人';
$string['peopleinmyinstitutions'] = 'マイインスティテューションの人';
$string['otherpeople'] = '他の人';
$string['addaccess'] = '「 %s 」へのアクセスを追加する';
$string['addaccessinstitution'] = 'インスティテューション「 %s 」へのアクセスを追加する';
$string['addaccessgroup'] = 'グループ「 %s 」へのアクセスを追加する';
$string['sharewithmaximum'] = 'あなたはポートフォリオを最大 %d 人またはグループで共有できます。';
$string['shareallwithmaximum'] = 'あなたは選択されたポートフォリオを最大 %d 人またはグループで共有できます。';
$string['submitconfirm1'] = 'あなたが「 %s 」を「 %s 」に送信した場合、コピーが作成されて評価のために送信されます。あなたはオリジナルのポートフォリオの編集を継続できます。しかし、あなたはリリースされるまで送信済みのコピーは編集できません。本当にあなたのポートフォリオを送信してもよろしいですか?';
$string['submitconfirm2'] = 'あなたがこのポートフォリオをグループ「 %s 」に送信した場合、評価のためにコピーが作成されます。あなたはオリジナルのポートフォリオの作業を続行できます。送信されたコピーはリリースされるまで編集できません。';
$string['submitconfirm3'] = 'ポートフォリオ「 %s 」をグループ「 %s 」に送信する';
$string['portfoliosubmitted'] = 'ポートフォリオが送信されました。 あなたは<a href="%s">送信を表示できますが</a>、リリースされるまでは編集できません。';
$string['viewnotsubmitted'] = '現在、ポートフォリオは送信されていません。';
$string['collectionviewsalreadysubmitted'] = 'このコレクション内のページはすでに送信されています: 「 %s 」
リリースまたはコレクションから削除されるまであなたはコレクションを送信できません。';
$string['viewalreadysubmitted'] = 'このページはすでに別の課題またはグループに送信されています。';
$string['collectionalreadysubmitted'] = 'このコレクションはすでに別の課題またはグループに送信されています。';
$string['collectionsubmissionexceptiontitle'] = 'コレクションを送信できませんでした。';
$string['collectionsubmissionexceptionmessage'] = '以下の理由からこのコレクションを送信できません:';
$string['cantsubmitcopyfailed'] = 'このポートフォリオのコピーを作成できませんでした。何も送信されていません。';
$string['cantsubmitemptycollection'] = 'このコレクションにはページが含まれていません。';
$string['cantsubmitneedgrouporsubmittedhost1'] = '送信はグループまたは学習管理システムの活動に実行される必要があります。';
$string['submittedtimetitle'] = '- 送信日時 %s';
$string['viewsubmissionexceptiontitle'] = 'ページを送信できませんでした。';
$string['viewsubmissionexceptionmessage'] = '以下の理由からこのページを送信できません:';
$string['submitviewtogroup'] = '評価のため「 %s 」を「 %s 」に送信する';
$string['submit_view_for_assessment'] = '「 %s 」を評価のために提出する';
$string['cantsubmitviewtogroup'] = 'あなたは評価を目的としてこのページをこのグループに送信できません。';
$string['cantsubmitcollectiontogroup'] = 'あなたはこのコレクションを送信できません。';
$string['cantsubmittogroup'] = 'あなたはこのグループに送信できません。';
$string['cantdeleteview1'] = 'あなたにはこのページを削除するパーミッションがありません。';
$string['cantdeleteviewgroup'] = 'グループが編集期間外であるため、あなたはこのページを削除できません。';
$string['cantdeleteviewgroupmember'] = 'あなたには必要なグループメンバシップがないため、このページを削除できません。';
$string['cantdeleteviewsubmission'] = '評価中のため、あなたはこのページを削除できません。';
$string['cantdeleteviewsubmitted'] = '評価のために送信されているため、あなたはこのページを削除できません。';
$string['delete_view'] = 'ページを削除する';
$string['deletespecifiedview'] = 'ページ「 %s 」を削除する';
$string['deletespecifiedview_group'] = 'グループページ「 %s 」を削除する';
$string['deleteviewconfirm1'] = '本当にこのページを削除してもよろしいですか? 元に戻せません。';
$string['deleteviewconfirm_group'] = '本当にこのグループページを削除してもよろしいですか? 元に戻せません。';
$string['deleteviewconfirmbackup1'] = '<a href="%sexport/index.php?view=%s">エクスポート</a>によるこのページのバックアップ作成をご検討ください。';
$string['deleteviewconfirmnote3'] = '<strong>注意:</strong> あなたがこのページでリンクしたファイルおよび日誌エントリすべてはまだ利用可能です。<br>しかし、このページに投稿されたコメントはすべて削除されます。';
$string['deleteviewconfirmnote2'] = 'このページはコレクション<a href="%s">「 %s 」</a>の一部です。';
$string['editaccesspagedescription7'] = 'デフォルトではあなたのポートフォリオはあなたのみ閲覧できます。このページではあなたに加えて誰がポートフォリオにアクセスできるか決定します。';
$string['editaccessdescription'] = 'あなたは複数アイテムをチェックボックスで選択して同じ設定にできます。選択完了後、続けるにはスクロールダウンして「保存」をクリックしてください。';
$string['editaccessgrouppagedescription1'] = 'デフォルトではポートフォリオを追加および編集できるグループメンバのみグループポートフォリオを閲覧できます。あなたは複数アイテムをチェックボックスで選択して同じ設定にできます。選択完了後、続けるにはスクロールダウンして「保存」をクリックしてください。';
$string['editaccessinstitutionpagedescription'] = 'デフォルトではあなたのインスティテューションコレクションおよびページはあなたのインスティテューション管理者のみ閲覧できます。あなたは複数アイテムをチェックボックスで選択して同じ設定にできます。選択完了後、続けるにはスクロールダウンして「保存」をクリックしてください。';
$string['editaccesssitepagedescription'] = 'デフォルトではサイトコレクションおよびページはサイト管理者のみ閲覧できます。あなたは複数アイテムをチェックボックスで選択して同じ設定にできます。選択完了後、続けるにはスクロールダウンして「保存」をクリックしてください。';
$string['editsecreturlsintable'] = '個別に生成する必要があるためこのページでは<b>シークレットURL</b>を設定できません。シークレットURLを設定するには<a href="%s">コレクションおよびページの一覧</a>に戻ってください。';
$string['editaccessinvalidviewset2'] = '無効な一連のポートフォリオの共有パーミッションを編集しようとしました。';
$string['overridingstartstopdate'] = '開始/終了日のオーバーライド';
$string['overrides_help'] = '<h1>開始/終了日のオーバーライド</h1>
<p>優先する開始日および/または終了日を設定できます。あなたが他のアクセス権を付与しているかどうかに関わらず、他の人は開始日より前および終了日より後にあなたのポートフォリオを閲覧できません。</p>';
$string['emptylabel'] = 'このラベルのテキストを入力するにはここをクリックしてください。';
$string['viewinformationsaved'] = 'ページ情報が正常に保存されました。';
$string['canteditdontown'] = 'あなたの所有ではないためこのページを編集できません。';
$string['canteditsubmitted'] = '評価を目的として %s に送信されたためあなたはこのページを編集できません。あなたはチュータがページをリリースするまで待つ必要があります。';
$string['canteditsubmission'] = '送信済みのため、あなたはこのページを編集できません。';
$string['notsubmitted'] = '未送信';
$string['Submitted'] = '送信済み';
$string['archiving'] = 'アーカイブ待ち';
$string['released'] = 'リリース済み';
$string['submittedforassessment'] = '評価のために送信済み';
$string['blocknotinview'] = 'ID「 %d 」のセクションはページにありません。';
$string['viewcreatedsuccessfully'] = 'ページが正常に作成されました。';
$string['viewaccesseditedsuccessfully'] = 'ページアクセスが正常に保存されました。';
$string['accesssavedsuccessfully'] = 'アクセス設定が正常に保存されました。';
$string['viewsavedsuccessfully'] = 'ページが正常に保存されました。';
$string['savedtotimeline'] = 'タイムラインに保存されました。';
$string['updatedaccessfornumviews1'] = '%d ページのアクセスルールが更新されました。';
$string['cantversionviewinvalid'] = '提供されたページIDが有効ではありません。';
$string['cantversionvieweditpermissions'] = 'あなたにはこのページを編集するためのパーミッションがありません。';
$string['cantversionviewsubmitted'] = '評価を目的として送信されたためあなたはこのページを編集できません。あなたはリリースされるまで待つ必要があります。';
$string['cantversionviewgroupeditwindow'] = 'あなたはこのページを編集できません。グループ編集可能期間外です。';
$string['cantversionoldlayout'] = 'あなたは古いレイアウトのタイムラインバージョンのページを保存できません。あなたは新しいグリッドレイアウトに変換する必要があります。変換するには単にページを編集してください。レイアウトが変換されます。';
$string['cantaddannotationinoldlayout'] = 'あなたはこのページにアノテーションを追加できません。最初にページを編集してページレイアウトを変換してください。';
$string['invalidcolumn'] = 'カラム %s は範囲外です。';
$string['confirmcancelcreatingview'] = 'このページは作成完了していません。本当にキャンセルしてもよろしいですか?';
$string['groupviewurltaken'] = 'このURLのページはすでに存在します。';
$string['displayview'] = 'ページを表示する';
$string['editthisview'] = '編集';
$string['returntoviews1'] = 'ポートフォリオに戻る';
$string['returntoinstitutionportfolios1'] = 'インスティテューションポートフォリオに戻る';
$string['returntositeportfolios1'] = 'サイトポートフォリオに戻る';
$string['success.addblocktype'] = 'セクションが正常に追加されました。';
$string['err.addblocktype'] = 'あなたのページにブロックを追加できませんでした。';
$string['success.moveblockinstance'] = 'ブロックが正常に移動されました。';
$string['err.moveblockinstance'] = '指定した位置にブロックを移動できませんでした。';
$string['success.removeblockinstance'] = 'ブロックが正常に削除されました。';
$string['err.removeblockinstance'] = 'ブロックを削除できませんでした。';
$string['success.addcolumn'] = 'カラムが正常に追加されました。';
$string['err.addcolumn'] = '新しいカラムの追加に失敗しました。';
$string['success.changetheme'] = 'テーマが正常に更新されました。';
$string['err.changetheme'] = 'テーマを更新できませんでした。';
$string['success.copyblockinstance'] = 'セクションを正常にコピーしました。';
$string['err.copyblockinstance'] = 'セクションのコピーに失敗しました。';
$string['success.changeblockinstance'] = '正常にプレースホルダセクションを変更しました。';
$string['err.changeblockinstance'] = 'プレースホルダセクションの変更に失敗しました。';
$string['success.revertblockinstance'] = 'セクションを正常に元に戻しました。';
$string['err.revertblockinstance'] = 'セクションを元に戻せませんでした。';
$string['success.configureblockinstance'] = 'セクションを正常に設定しました。';
$string['err.configureblockinstance'] = 'セクションの設定に失敗しました。';
$string['success.acsearch'] = '正常に検索できました。';
$string['err.acsearch'] = '検索に失敗しました。';
$string['confirmcloseblockinstance'] = '本当にあなたの変更を保存せずに続けてもよろしいですか?';
$string['confirmdeleteblockinstance'] = '本当にこのセクションを削除してもよろしいですか?';
$string['blockinstanceconfiguredsuccessfully'] = 'セクションが正常に設定されました。';
$string['blockconfigurationrenderingerror'] = 'セクションを表示できなかったため設定に失敗しました。';
$string['blocks_edit_one_column_node'] = '警告: あなたはレスポンシブ表示モードです。

あなたは安全にコンテンツを編集できます。セクションを追加または移動した場合、保存されたレイアウトが更新されます。';
$string['blocksinstructionajaxlive2'] = 'これはあなたのページのプレビューです。変更は自動的に保存されます。<br>新しいセクションを作成するには「+」ボタンをページ上にドラッグしてください。そして、コンテンツタイプを選択してください。セクションの位置を変更するにはページ上でドラッグしてください。';
$string['blockchangedsuccess'] = 'プレースホルダセクションを「 %s 」セクションに正常に変更しました。';
$string['blockchangederror'] = '「 %s 」セクションへの変更に失敗しました。';
$string['blockchangedbacksuccess'] = 'セクションをプレースホルダセクションに戻しました。';
$string['blockchangedbackerror'] = 'セクションをプレースホルダセクションに戻せませんでした。';
$string['addblock'] = 'セクションを追加する: %s';
$string['blockcell'] = 'セル';
$string['blockorder'] = 'ポジション';
$string['rownr'] = '行 %s';
$string['nrrows'] = '%s 行';
$string['addnewblockdrag1'] = 'ドラッグまたはクリックして新しいセクションを追加する';
$string['addnewblockdragfor'] = 'ボタンをドラッグまたは選択して新しい「 %s 」セクションを追加する';
$string['addnewblockaccessible'] = 'ボタンを選択して新しいセクションを追加する';
$string['addnewblockaccessiblefor'] = 'ボタンを選択して新しいセクション「 %s 」を追加する';
$string['addnewblock'] = '新しいセクションを追加する';
$string['addnewblockfor'] = '新しい %s セクションを追加する';
$string['addnewblockhere'] = 'ここに新しいセクションを追加する';
$string['add'] = '追加';
$string['addcolumn'] = 'カラムを追加する';
$string['addpage'] = 'ページを追加する';
$string['remove'] = '削除';
$string['moveblock2'] = 'セクションを移動する';
$string['moveblock'] = '%s セクションを移動する';
$string['movethisblock'] = 'このセクションを移動する';
$string['Configure1'] = '編集';
$string['configureblock3'] = 'セクションを編集する';
$string['configureblock1'] = '%s セクションを設定する (ID %s)';
$string['configurethisblock1'] = 'このセクションを設定する (ID %s)';
$string['closeconfiguration'] = '設定を閉じる';
$string['removeblock2'] = 'セクションを削除する';
$string['removeblock1'] = '%s セクションを削除する (ID %s)';
$string['removethisblock1'] = 'このセクションを削除する (ID %s)';
$string['copyblockId'] = 'セクションをコピーする (ID %s)';
$string['copyblocktitleId'] = '%s セクションをコピーする (ID %s)';
$string['copyblock'] = 'コピーする';
$string['sectiontitle'] = 'セクションタイトル';
$string['celltitle'] = 'セル';
$string['blockrecovery'] = 'バックアップをリストアする';
$string['blockrecoverydescription'] = 'あなたの元のコンテンツに戻せます。';
$string['restorebackupstring'] = '本当にあなたの現在のコンテンツと置換してもよろしいですか?';
$string['restore_backup_desc'] = 'これはあなたが最後に変更を保存する前のコンテンツです。現在のコンテンツと置換するにはリストアしてください。';
$string['basicoptions'] = '基本オプション';
$string['advancedoptions'] = '高度なオプション';
$string['Row'] = '行';
$string['layoutpreviewimage'] = 'レイアウトプレビューイメージ';
$string['Help'] = 'ヘルプ';
$string['blockhelp'] = 'ブロックヘルプ';
$string['by'] = 'by';
$string['viewtitleby'] = '%s by <a href="%s">%s</a>';
$string['viewauthor'] = 'by <a href="%s">%s</a>';
$string['viewauthorname'] = '<a href="%s">%s</a>';
$string['viewauthornolink'] = 'by %s';
$string['in'] = '-';
$string['timeofsubmission'] = '送信日時';
$string['column'] = 'カラム';
$string['row'] = '行';
$string['columns'] = 'カラム';
$string['rows'] = '行';
$string['blocktypecategory.external'] = '外部';
$string['blocktypecategory.fileimagevideo'] = 'メディア';
$string['blocktypecategory.general'] = '一般';
$string['blocktypecategory.internal'] = '個人情報';
$string['blocktypecategorydesc.external'] = '外部オプションを表示するにはクリックしてください。';
$string['blocktypecategorydesc.fileimagevideo'] = 'メディアオプションを表示するにはクリックしてください。';
$string['blocktypecategorydesc.general'] = '一般オプションを表示するにはクリックしてください。';
$string['blocktypecategorydesc.internal'] = '個人情報オプションを表示するにはクリックしてください。';
$string['blocktypecategorydesc.blog'] = '日誌オプションを表示するにはクリックしてください。';
$string['draft'] = '下書き';
$string['drafttextblockdescription'] = 'あなたがテキストを誰にも表示したくない場合、コンテンツを下書きとして保存してください。テキストが公開された場合、再度下書きには戻せません。';
$string['notitle'] = 'タイトルなし';
$string['clickformoreinformation1'] = '詳細情報を表示およびコメントを追加するには選択してください。';
$string['detailslinkalt1'] = 'コメントおよび詳細';
$string['Browse'] = '閲覧';
$string['Search'] = '検索';
$string['noartefactstochoosefrom'] = '申し訳ございません、選択するアーティファクトはありません。';
$string['access'] = 'アクセス';
$string['noaccesstoview'] = 'あなたにはこのページにアクセスするためのパーミッションがありません。';
$string['wrongblocktype'] = '提供されたIDは有効なセクションタイプのものではありません。';
$string['changeviewtheme'] = 'あなたがこのページに選択したテーマは廃止されています。別のテーマを選択してください。';
$string['nothemeselected1'] = 'インスティテューションテーマを使用する';
$string['usesitetheme'] = 'サイトテーマを使用する';
$string['quickedit'] = 'クイック編集';
$string['Template'] = 'テンプレート';
$string['allowcopying'] = 'コピーを許可する';
$string['accessurl.template_help'] = '<h1>コピーを許可する</h1><p>あなたが選択したポートフォリオにアクセスできる人は独自のコピーを作成できます。</p>';
$string['editaccess.template_help'] = '<h1>コピーを許可する</h1><p>あなたが選択したポートフォリオにアクセスできる人は独自のコピーを作成できます。</p>';
$string['retainviewrights2'] = 'ポートフォリオのコピー時にアクセスを保持する';
$string['retainviewrights_help'] = '<h1>コピーされたポートフォリオの閲覧アクセスを保持する</h1><p>選択したポートフォリオのいずれかを誰かがコピーした場合、あなたはすぐにそのポートフォリオにアクセスできるようになります。ポートフォリオのオーナは後からそのアクセス権を取り消せます。</p>';
$string['retainviewrightsgroup_help'] = '<h1>コピーされたポートフォリオの閲覧アクセスを保持する</h1><p>選択したポートフォリオのいずれかを誰かがコピーした場合、このグループのメンバはすぐにそのポートフォリオにアクセスできるようになります。ポートフォリオのオーナは後からそのアクセス権を取り消せます。</p>';
$string['choosetemplatepageandcollectiondescription1'] = '<p>テンプレートとして使用するポートフォリオを検索してください。タイトルの選択でページをプレビューしてください。「ページをコピーする」または「コレクションをコピーする」を選択してコピーした後、編集を開始してください。</p>';
$string['choosetemplategrouppageandcollectiondescription'] = '<p>あなたの現在のグループのメンバとしてテンプレートとして使用するポートフォリオを検索してください。タイトルの選択でページをプレビューしてください。「ページをコピーする」または「コレクションをコピーする」を選択してコピーした後、編集を開始してください</p><p><strong>注意:</strong>現在、グループは日誌、日誌エントリ、プランおよびレジュメ情報のコピーを作成できません。</p>';
$string['choosetemplateinstitutionpageandcollectiondescription'] = '<p>インスティテューションポートフォリオのテンプレートとして使用するポートフォリオを検索してください。タイトルの選択でページをプレビューしてください。「ページをコピーする」または「コレクションをコピーする」を選択してコピーした後、編集を開始してください</p><p><strong>注意:</strong>現在、インスティテューションは日誌、日誌エントリ、プランおよびレジュメ情報のコピーを作成できません。</p>';
$string['choosetemplatesitepageandcollectiondescription1'] = '<p>サイトポートフォリオのテンプレートとして使用するポートフォリオを検索してください。タイトルの選択でページをプレビューしてください。「ページをコピーする」または「コレクションをコピーする」を選択してコピーした後、編集を開始してください</p><p><strong>注意:</strong>現在、サイトレベルのページで日誌、日誌エントリ、プランおよびレジュメ情報のコピーを作成できません。</p>';
$string['filescopiedfromviewtemplate'] = '%s からコピーされたファイル';
$string['viewfilesdirname'] = 'ページファイル';
$string['viewfilesdirdesc'] = 'コピーされたページのファイルです。';
$string['thisviewmaybecopied'] = 'コピーが許可されています。';
$string['thisviewmaynotbecopied'] = 'コピーは許可されていません。';
$string['copythisportfolio'] = 'このポートフォリオをコピーする';
$string['copyview'] = 'ページをコピーする';
$string['createemptyview'] = '空のページを作成する';
$string['copyaview'] = 'ページをコピーする';
$string['copyvieworcollection1'] = 'ポートフォリオをコピーする';
$string['confirmaddtitle1'] = 'ポートフォリオを作成する';
$string['confirmadddesc'] = 'あなたが作成したいものを選択してください:';
$string['confirmcopytitle'] = 'コピーを確認する';
$string['confirmcopydesc'] = 'あなたがコピーしたいものを選択してください:';
$string['confirmcopydesctogroup'] = 'アウトカムポートフォリオをコピーしたいグループを選択してください:';
$string['Untitled'] = 'タイトルなし';
$string['copyforexistingmembersprogress'] = 'ポートフォリオを既存のグループメンバにコピーする';
$string['existinggroupmembercopy'] = '既存のグループメンバにコピーする';
$string['editaccess.existinggroupmembercopy_help'] = '<h1>既存のグループメンバにコピーする</h1><p>選択したポートフォリオをすべてのグループメンバのパーソナルエリアにコピーします。コピーはキューに入れられた後、スケジュールタスクにより処理されます。それぞれメンバは1回のみコピーを受け取ります。スイッチは保存後にリセットされます。</p>';
$string['accessurl.existinggroupmembercopy_help'] = '<h1>既存のグループメンバにコピーする</h1><p>選択したポートフォリオをすべてのグループメンバのパーソナルエリアにコピーします。コピーはキューに入れられた後、スケジュールタスクにより処理されます。それぞれメンバは1回のみコピーを受け取ります。スイッチは保存後にリセットされます。</p>';
$string['copyfornewusers'] = '新しいアカウントにコピーする';
$string['accessurl.copynewuser_help'] = '<h1>新しいアカウントにコピーする</h1><p>選択したポートフォリオをそれぞれの新しいアカウントに自動的にコピーします。アカウント保持者が後で再度コピーできるようにするには一般的なコピーを有効にしてください。</p>';
$string['editaccess.copynewuser_help'] = '<h1>新しいアカウントにコピーする</h1><p>選択したポートフォリオをそれぞれの新しいアカウントに自動的にコピーします。アカウント保持者が後で再度コピーできるようにするには一般的なコピーを有効にしてください。</p>';
$string['copyfornewmembers'] = '新しいインスティテューションメンバにコピーする';
$string['copyfornewmembers_help'] = '<h1>新しいインスティテューションメンバにコピーする</h1><p>インスティテューション「 %s 」のすべての新しいメンバに選択したポートフォリオのパーソナルコピーを自動的に作成します。これらのメンバが必要に応じて選択したポートフォリオをコピーできるように一般的なコピーを許可してください。</p>';
$string['copyfornewgroups'] = '新しいグループにコピーする';
$string['editaccess.copyfornewgroups_help'] = '<h1>新しいグループにコピーする</h1><p>選択したグループタイプのすべての新しいグループに選択したポートフォリオのコピーを作成します。</p>';
$string['accessurl.copyfornewgroups_help'] = '<h1>新しいグループにコピーする</h1><p>選択したグループタイプのすべての新しいグループに選択したポートフォリオのコピーを作成します。</p>';
$string['owner'] = 'オーナ';
$string['Owner'] = 'オーナ';
$string['owners'] = 'オーナ';
$string['show'] = '表示';
$string['searchviewsbyowner'] = 'ページをオーナで検索します:';
$string['selectaviewtocopy'] = 'あなたがコピーしたいページを選択してください:';
$string['listviews'] = 'ページを一覧表示する';
$string['nocopyableviewsfound'] = 'あなたがコピーできるページはありません。';
$string['noownersfound'] = 'オーナは見つかりませんでした。';
$string['Preview'] = 'プレビュー';
$string['viewscopiedfornewusersmustbecopyable'] = 'あなたは新しいアカウントにページがコピーされるよう設定する前にコピーを許可する必要があります。';
$string['viewswithretainviewrightsmustbecopyable'] = 'あなたはページが閲覧アクセスを保持するよう設定する前にコピーを許可する必要があります。';
$string['viewscopiedfornewgroupsmustbecopyable'] = 'あなたは新しいグループにページがコピーされるよう設定する前にコピーを許可する必要があります。';
$string['copynewusergroupneedsloggedinaccess'] = '新しいアカウントまたはグループにコピーされたページは登録済みの人にアクセス権を与える必要があります。';
$string['viewcopywouldexceedquota'] = 'このページを追加した場合、あなたのファイルクオータを越えてしまいます。';
$string['viewcreatewouldexceedquota'] = 'このページを作成した場合、あなたのファイルクオータを越えてしまいます。';
$string['blockcopypermission'] = 'コピーパーミッション';
$string['defaultsort'] = 'アルファベット順';
$string['latestcreated'] = '作成日時';
$string['latestmodified'] = '最終更新日時';
$string['latestviewed'] = '最終閲覧日時';
$string['mostvisited'] = '閲覧回数';
$string['mostcomments1'] = 'コメント数';
$string['header_type'] = 'タイプ';
$string['header_title'] = 'タイトル';
$string['header_pages'] = 'ページ';
$string['header_description'] = '説明';
$string['header_tags'] = 'タグ';
$string['dashboard'] = 'ダッシュボード';
$string['Profile'] = 'プロファイル';
$string['profile'] = 'プロファイル';
$string['Portfolio'] = 'ポートフォリオ';
$string['Portfolios'] = 'ポートフォリオ';
$string['Pages'] = 'ページ';
$string['Collection'] = 'コレクション';
$string['Grouphomepage'] = 'グループホームページ';
$string['grouphomepage'] = 'グループホームページ';
$string['Progress'] = 'ポートフォリオ完了';
$string['progress'] = 'ポートフォリオ完了';
$string['activity'] = '活動';
$string['Activity'] = '活動';
$string['grouphomepagedescription'] = 'グループホームページにはこのグループのAboutタブに表示されるコンテンツを含みます。';
$string['pageaccessrules'] = 'ページアクセスルール';
$string['sharedwithme'] = '私への共有';
$string['sharedwithellipsis'] = '共有対象 ...';
$string['sharedwithdescription'] = 'あなたがこのセクションに表示したい他の人のポートフォリオを選択してください。';
$string['titleanddescription'] = 'タイトル、説明、タグ';
$string['titleanddescriptionnotags'] = 'タイトル、説明';
$string['titleanddescriptionandtagsandowner'] = 'タイトル、説明、タグ、オーナ';
$string['tagsonly'] = 'タグのみ';
$string['tagsonly1'] = 'タグ';
$string['matchalltags'] = 'すべてのタグに合致する';
$string['matchalltagsdesc'] = 'タグをカンマで区切ってください。例: 猫,ぶち猫';
$string['sharedwith'] = '共有対象';
$string['sharewith'] = '共有対象';
$string['general'] = '一般';
$string['searchfor'] = '検索 ...';
$string['institutions'] = 'インスティテューション';
$string['groups'] = 'グループ';
$string['search'] = '検索';
$string['Me'] = '私';
$string['entersearchquery'] = '検索クエリを入力してください。';
$string['allow'] = '許可';
$string['comments'] = 'コメント';
$string['moderate'] = 'モデレート';
$string['moderatecomments'] = 'コメントをモデレートする';
$string['review'] = 'レビュー';
$string['sharedby'] = '共有';
$string['retractable'] = 'コンテンツを格納する';
$string['retractable_help'] = '<h1>コンテンツを格納する</h1>
<p>セクションの表示方法を選択してください:</p>
<dl>
<dt>No<dt><dd>セクションのタイトルおよびコンテンツはすべて表示されます。</dd>
<dt>Yes</dt><dd>あなたがページを表示している間、このセクションを格納できます。次回アクセス時、再び展開された状態になります。</dd>
<dt>自動格納</dt> <dd>あなたがセクションを展開して内容を確認するまでタイトルのみ表示されます。セクションにタイトルが設定されている場合のみ、あなたはこのオプションを利用できます。</dd>
</dl>';
$string['retractedonload'] = '自動格納';
$string['textbox1'] = 'ノート';
$string['image'] = 'イメージ';
$string['addcontent'] = 'コンテンツを追加する';
$string['theme'] = 'テーマ';
$string['theme_help'] = '<h1>テーマ</h1><p>ページのテーマを選択してください。</p>';
$string['lockblocks1'] = 'セクションの削除を防ぐ';
$string['lockblocks_help'] = '<h1>セクションの削除を防ぐ</h1><p>あなｔがページを編集する際にセクションが削除されないようにできます。あなたはセクションの位置およびサイズを引き続き変更できます。あなたは必要に応じてセクションを削除できるようこの設定はいつでも変更できます。</p>';
$string['lockblocksinstitution_help'] = '<h1>セクションの削除を防ぐ</h1><p>あなｔがページを編集する際にセクションが削除されないようにできます。あなたはセクションの位置およびサイズを引き続き変更できます。あなたは必要に応じてセクションを削除できるようこの設定はいつでも変更できます。</p>';
$string['instructions'] = 'インストラクション';
$string['advanced'] = '高度';
$string['timeline'] = 'タイムライン';
$string['timelinespecific'] = '%s のタイムライン';
$string['savetimeline'] = 'タイムラインに保存する';
$string['savetimelinespecific'] = '%s のタイムラインを保存する';
$string['noversionsexist'] = 'ページ「 %s 」に表示するための保存されたバージョンはありません。';
$string['previousversion'] = '前のバージョン';
$string['nextversion'] = '次のバージョン';
$string['versionnumber'] = 'バージョン %s';
$string['gotonextversion'] = '次のバージョンに移動する';
$string['gotopreviousversion'] = '前のバージョンに移動する';
$string['loadingtimelinecontent'] = '「 %s 」のタイムラインを読み込んでいます。ページに多くのバージョンがある場合、この処理に時間を要する場合があります。';
$string['timelinemissingcontent'] = '一部のコンテンツが不足しているため %s を表示できません (バージョン %s)。';
$string['bottom'] = 'ボトム';
$string['top'] = 'トップ';
$string['blockssizeupdated'] = 'セクションサイズが正常に変更されました。';
$string['dimensionsnotset'] = 'セクションサイズが設定されていません。';
$string['dontaskagain'] = '承認および記憶する';
$string['pleaseconfirmtranslate'] = 'ページレイアウトを変換する';
$string['confirmconversionmessage'] = 'Mahara 19.10の一部として私たちはページレイアウトの新しい作成方法を導入しました。このページを編集できるようにするにはあなたは古いレイアウトを新しいレイアウトに変換する必要があります。

あなたがこのページのみを変換したい場合、「承認」をクリックしてください。すべてのページを変換して再度このメッセージを表示したくない場合、「承認および記憶する」をクリックしてください。このオプションはあなたの<a href="%s">プレファレンス</a>で変更できます。編集せずにページに戻るには「キャンセル」をクリックしてください。';
$string['accessibleview'] = 'アクセシブルレイアウト';
$string['accessibleviewdescription'] = '1カラムページレイアウトを作成してドラッグ＆ドロップの代わりにキーボードで編集します。';
$string['itemgrabbed'] = 'アイテムグラブ: %s';
$string['itemdropped'] = 'アイテムドロップ: %s';
$string['itemreorder'] = 'リストが並べ替えられました。%s アイテムのポジションが %s / %s になりました。';
$string['reordercancelled'] = '並べ替えがキャンセルされました。';
$string['accessibilitymodedescription1'] = 'このページではアクセシブルレイアウトが有効にされています。ページにセクションを追加するには「新しいセクションを追加する」ボタンをクリックしてください。<br>
このモードではページはページ幅一杯に次々と表示されます。セクションの位置を変更するにはそのセクションに移動して「Enter」キーでそのセクションを掴んだ後、あなたのキーボードの矢印キーでセクションのリストを上下に動かしてください。';
$string['blocktypeis'] = '%s セクションタイプ';
$string['coverimage'] = 'カバーイメージ';
$string['coverimagefolder'] = 'カバーイメージ';
$string['coverimage_help'] = '<h1>カバーイメージ</h1><p>推奨サイズは幅180ピクセル、高さ130ピクセルです。</p><p><strong>注意</strong>: 現在、カバーイメージはMahara 26.04では表示されません。</p>';
$string['locktemplate'] = 'テンプレート';
$string['locktemplate_help'] = '<h1>テンプレート</h1>
<p>この設定を有効にした場合、このページをパーソナルアカウントにコピーする人はページまたはアーティファクトのインストラクションを変更できなくまります。そして「ブロックの削除を防ぐ」オプションが有効にされます。</p>';
$string['linktooriginaltemplate'] = 'オリジナルテンプレート';
$string['linktooriginaltemplatedescription'] = 'このページはテンプレートをベースにしています。これはテンプレートへのリンクです。';
$string['linktooriginaltemplatedescriptiondeleted'] = 'このページはテンプレートをベースにしています。';
$string['deletedview'] = 'ページ削除';
$string['copylocked'] = 'コピーロック';
$string['copylockeddescription'] = 'これはテンプレートコピーです。このコピーのインストラクションフィールドをロック/ロック解除するにはこの設定を変更してください。';
$string['linktosubmissionoriginaltitle'] = 'オリジナルポートフォリオ';
$string['linktosubmissionoriginallink'] = '<a href="%s">%s</a>';
$string['linktosubmissionoriginaldescription'] = 'このポートフォリオは提出を目的として作成されたコピーです。あなたはリンクでオリジナルポートフォリオに移動できます。';
$string['linktosubmissionoriginaldeleted'] = '削除済み';
$string['linktosubmissionoriginaldeleteddescription'] = 'このポートフォリオは提出を目的として作成されたコピーです。オリジナルポートフォリオは削除されました。';
$string['linkedtosourceportfoliotitle'] = '提出';
$string['linkedtosourceportfoliodescription'] = 'この設定を「No」に切り替えた場合、オリジナルのポートフォリオとの関連付けが解除されます。あなたが提出を目的として作成したこのコピーは通常のポートフォリオと同様に使用できます。';
$string['linkedtosourceportfoliodescriptioninacollection'] = 'このページは送信されたコレクションの一部です。コレクション設定でコレクション全体の提出ステータスを変更できます。';
$string['canteditcollectionlocked'] = 'コレクションがロックされているため、ポートフォリオページを編集できません。';
$string['canteditprogress'] = 'コレクションがロックされているか、ページがテンプレートからコピーされているため、ポートフォリオ完了ページを編集できません。';
$string['accessdeniedaccesss'] = 'あなたはこれ以上アクセスパーミッションを変更できません。';
$string['signoff'] = '承認';
$string['signedoff'] = '承認';
$string['verified'] = '検証';
$string['verify'] = '検証';
$string['verification'] = '検証';
$string['signoffdetails'] = '承認詳細';
$string['pagestatus'] = 'ページステータス:';
$string['notsignedoff'] = 'まだ承認されていません。';
$string['notverified'] = 'まだ検証されていません。';
$string['verifynotyetpossible'] = 'ページを最初に承認する必要があるため、まだ検証できません。';
$string['signoffhelp'] = 'あなたが完了したページを表示します。';
$string['signoffhelppage'] = 'あなたのすべてのエビデンス追加を終了した場合、このページを「承認」マークしてください。';
$string['signoff_help'] = '<h1>承認</h1><p>この設定を有効にした場合、ポートフォリオオーナはこのページを承認して次のステップに進む準備ができたことを示せます。これはポートフォリオ完了ページのあるコレクションでの使用が最適です。</p>';
$string['verify_help'] = '<h1>検証</h1><p>この設定を有効にした場合、マネージャはポートフォリオの完了の一環としてこのページを検証する必要があります。</p>';
$string['signoffdesc1'] = 'ポートフォリオオーナはすべての要件を満たしていることを確認するため、それぞれのページに承認サインします。ポートフォリオ完了ページを含むコレクションでの使用が最適です。';
$string['verifydesc2'] = 'ポートフォリオ完了の一環としてマネージャがこのページを検証する必要があるかどうかを決定してください。';
$string['signoffpagetitle'] = '承認ページ';
$string['unsignoffpagetitle'] = '承認を削除する';
$string['verifypagetitle'] = 'ページを検証する';
$string['verifypagedesc'] = 'ポートフォリオオーナはすべての要件を満たしていますか？あなたはこれを設定解除できません。';
$string['signoffpagedesc1'] = 'すべての要件を満たした上であなたのエビデンスの追加を完了しましたか?';
$string['remove_signoff_with_verify_desc'] = '承認を削除してもよろしいですか? これにより承認も削除されます。';
$string['remove_signoff_only_desc'] = 'このページから承認を削除してもよろしいですか?';
$string['signoffpageconfirm'] = 'この処理を実行してもよろしいですか?';
$string['updatesignoff'] = 'ページ承認を更新する';
$string['updateverify'] = 'ページ検証を更新する';
$string['viewsignoffdetails'] = '承認詳細情報を表示する';
$string['signoffpage'] = 'このページを承認する';
$string['unsignoffpage'] = 'このページから承認を削除する';
$string['verifypage'] = 'このページを検証する';
$string['readyforverification'] = 'このページは検証準備を完了しています。';
$string['signedoffbyondate'] = '%s がこのページを %s に承認しました。';
$string['verifiedbyondate'] = '%s がこのページを %s に検証しました。';
$string['cannoteditaftersignoff'] = 'あなたはページ承認後に「 %s 」を更新できません。';
$string['signoffviewupdated'] = '承認ステータスが更新されました。';
$string['verifyviewupdated'] = '検証ステータスが更新されました。';
$string['removedverifynotificationsubject'] = '%s の検証が削除されました。';
$string['removedverifynotification'] = 'ページのオーナ %s が承認を削除しました。そのためあなたの検証も削除されました。再度検証をマークできる状態であるか確認するためページにアクセスしてください。';
$string['wrongsignoffviewrequest'] = 'あなたにはリクエストされた処理を実行するためのパーミッションがありません。';
$string['nocontent'] = '表示するコンテンツはありません。';
$string['startdate_rule'] = '開始日は完了日の前に設定してください。';
$string['add_activity_button'] = '活動ページを追加する';
$string['activity_info_fieldset'] = '活動情報';
$string['activity_info_title'] = '活動説明';
$string['activity_info_desc'] = '学習者が到達すべき活動を記述してください。これはページタイトルの長いバージョンです。';
$string['activity_info_subject'] = '件名';
$string['activity_info_subject_help'] = '<h1>件名</h1><p>この活動に最も適した件名を選択してください。</p>';
$string['activity_info_supervisor'] = '担当スタッフ';
$string['activity_info_activity_info_supervisor_help'] = '<h1>担当スタッフ</h1><p>この活動を担当するグループチュータまたはグループ管理者を選択してください。</p>';
$string['activity_info_start_date'] = '開始日';
$string['activity_info_end_date'] = '終了日';
$string['activity_info_start_date_help'] = '<h1>開始日</h1><p>学習者がこの活動で作業を開始する日付を選択してください。</p>';
$string['activity_info_end_date_help'] = '<h1>終了</h1><p>学習者がこの活動を完了する予定の日付を選択してください。</p>';
$string['activity_info_achievement_levels'] = '達成レベル';
$string['activity_info_achievement_levels_desc'] = 'この特定の活動に対する達成レベルを定義してください。';
$string['activity_info_achievement_level'] = 'レベル %s';
$string['activity_info_achievement_level_0'] = '未実証';
$string['activity_info_staff'] = '担当スタッフ';
$string['timeframe'] = '期間';
$string['subject'] = '件名';
$string['strategy_support'] = '戦略およびサポート';
$string['strategy_support_desc'] = 'あなたが学習者をサポートするための戦略およびサポート推奨を記述してください。';
$string['resources_support'] = 'リソース';
$string['resources_support_desc'] = 'あなたの使用リソースおよび学習者のサポート方法を記述してください。';
$string['learner_support'] = '学習者サポート';
$string['learner_support_desc'] = 'この活動を達成するためにあなたが学習者をどのようにサポートしたか記述してください。';
$string['supportupdatedfor'] = '「 %s 」更新完了';
$string['index_help'] = '<h1>ポートフォリオ</h1>
<h2>ページ</h2> <p>ページにはあなたが整理して他の人に提示するアーティファクトのセレクションが含まれています。これには次のようなものが含まれます:</p>
<ul>
<li>選択済みファイル</li>
<li>レジュメ詳細</li>
<li>テキスト (あなたが追加したコメント、インストラクションまたは説明)</li>
<li>日誌エントリ</li>
<li>ビデオおよびオーディオファイル</li>
<li>外部ブログへのRSSフィード</li>
<li>その他</li>
</ul>
<p>あなたは「コンテンツ」で収集したアーティファクトを必要な数のページで再利用できます。</p> 
<h2>コレクション</h2>
<p>コレクションとは互いにリンクされて同じアクセスパーミッションのある一連のページのことです。コレクションはいくつでも作成できますが、1つのページを複数のコレクションに設定できません。</p>
<p>あなたはコレクションをゼロから作成することも、既存のコレクションをコピーすることもできます。あなた自身のコレクションでも、あなたがコピーできる他の人のコレクションでもコピーできます。</p> 
<h2>送信</h2>
<p>あなたが評価のために送信したポートフォリオは「送信済みポートフォリオを表示する」オプションを選択しない限り、デフォルトでは表示されません。</p>';
$string['showsubmissions_help'] = '<h1>送信済みポートフォリオを表示する</h1>
<p>あなたがこのオプションを選択した場合、評価のために送信したポートフォリオが表示されます。これには現在レビュー中で編集できないポートフォリオおよびリリース済みのポートフォリオが含まれます。</p>
<p>あなたが後者をページまたはコレクションの設定で通常のポートフォリオに変換した場合、元のポートフォリオの代わりに編集して作業を継続できます。</p>';
$string['blocks_help'] = '<h1>ページを編集する</h1>
<p>あなたの変更は自動的に保存されます。</p>
<ul class="list-unstyled">
<li class="d-flex gap-2 mb-1"><span class="icon icon-add mt-1" role="presentation" aria-hidden="true"></span><span>「+」: 選択またはドラッグしてセクションを追加した後、コンテンツタイプを選択してください。</span></li>
<li class="d-flex gap-2 mb-1"><span class="icon icon-text mt-1" role="presentation" aria-hidden="true"></span><span>[テキスト]等のセクションタイプボタン: 選択またはドラッグしてそのタイプのセクションを追加してください。</span></li>
<li class="d-flex gap-2 mb-1"><span class="icon icon-ellipsis-h mt-1" role="presentation" aria-hidden="true"></span><span>「その他のオプション」: ページを設定または共有する</span></li>
<li class="d-flex gap-2 mb-1"><span class="icon icon-display mt-1" role="presentation" aria-hidden="true"></span><span>「ページを表示する」: 他の人にどのようにページが表示されるか確認した後、「編集」を選択して戻ってください。</span></li>
</ul>
<p>セクションをドラッグして並べ替えます。アクセシビリティレイアウトでは何もドラッグできません。「+」ボタンおよびセクションタイプのボタンを選択した後、移動ボタンでセクションを移動してください。「Enter」キーを押して矢印キーを使用した後、再度「Enter」キーを押してください。キャンセルするには「Esc」を押してください。</p>';
$string['share_help'] = '<h1>私からの共有</h1>
<p>「共有」ボタンでアカウント保持者のアクセス権限を設定するか、ポートフォリオを公開することであなたのポートフォリオを他の人と共有できます。</p><p>「シークレットURL」ボタンでアカウントのない人のアクセスを設定してください。あなたのポートフォリオが検索エンジンで検索可能になることはありません。</p>';
$string['editaccess_help'] = '<h1>共有</h1>
<p>デフォルトではポートフォリオを閲覧できるのはあなただけです。ドロップダウンメニューの「共有対象」→「検索」からパブリック、登録済みアカウント保持者、インスティテューション、グループまたは個人と共有してください。</p>
<p>オプションでアクセス日を設定して特定の期間に利用制限できます。アクセスルールは重複する可能性があるため、個人は複数のルールでアクセスできる場合があります。</p>
<p><strong>例:</strong> Paulaさんが「The Portfolio Club」に参加している場合、今日個人アクセス権、そして明日グループアクセス権を付与することで両日にポートフォリオにアクセスできるようになります。</p>';
$string['urls_help'] = '<h1>シークレットURL</h1>
<p>あなたのポートフォリオをアカウントのない人と推測が難しいリンクで共有しましょう。メールに貼り付けるだけです。</p>';
$string['sharedviews_help'] = '<h1>私への共有</h1>
<p>以下、あなたに共有されているポートフォリオの一覧を示します:</p>
<ul>
<li>直接</li>
<li>フレンドとして</li>
<li>グループのメンバとして</li>
<li>インスティテューションのメンバとして</li>
<li>すべての登録者</li>
<li>パブリック (シークレットURLを除く)</li>
</ul>';
$string['sharedviews.completionpercentage_help'] = '<h1>完了パーセンテージ</h1>
<p>これはこのポートフォリオに含まれる「承認」が有効にされているページの全体的な完了パーセンテージです。</p>';
$string['sharedviews.verification_help'] = '<h1>レビュー</h1>
<p><span class="icon icon-checkbox-checked icon-unfilled text-success" role="presentation" aria-hidden="true"></span>: このポートフォリオの主ステートメントは確認を許可された人により確認されています。</p>
<p><span class="icon icon-checkbox-unchecked icon-unfilled" role="presentation" aria-hidden="true"></span>: このポートフォリオの主ステートメントはまだ確認されていません。</p>
<p><span class="icon icon-minus" role="presentation" aria-hidden="true"></span>: このポートフォリオに利用可能な主ステートメントはありません。</p>';
$string['grouplabels_help'] = '<h1>ラベル付けされたグループのみ表示する</h1><p>選択されたラベルのグループのみダッシュボードに表示されます。</p>';
$string['accessurl.approvecomments_help'] = '<h1>コメントをモデレートする</h1><p>あなたが承認するまでページおよびアーティファクトに対するコメントはあなたにのみ表示されます。ログインしていない人からのコメントは常にモデレーションキューに入れられた上であなたの承認が必要となります。</p>';
