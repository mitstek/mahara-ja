<?php
/**
 *
 * @package    mahara
 * @subpackage lang (Japanese)
 * @translator Mitsuhiro Yoshida (https://mitstek.com/)
 * @started    2008-01-19 11:25:00 UTC
 * @updated    2026-12-28 16:40:24 UTC
 * @license    https://www.gnu.org/licenses/gpl-3.0.html GNU GPL version 3 or later
 * @copyright  For copyright information on Mahara, please see the README file distributed with this software.
 *
 */

defined('INTERNAL') || die();

$string['Framework'] = 'スマートエビデンスフレームワーク';
$string['frameworknav'] = 'スマートエビデンス';
$string['frameworks'] = 'インストール済みフレームワーク';
$string['frameworksdesc1'] = 'このサイトで利用可能な管理フレームワークです。';
$string['taskscompleted'] = 'タスク完了';
$string['addpages'] = 'あなたがスマートエビデンスマップに表示させたい場合、さらにこのコレクションにページを追加してください。';
$string['addframework'] = 'フレームワークを追加する';
$string['frameworkupdated'] = 'フレームワークが更新されました。';
$string['matrixfile'] = 'マトリクスファイル';
$string['matrix_help'] = '<h1>マトリクスファイル</h1><p>JSONエンコードされたフレームワークを含む.matrixファイルです。</p>';
$string['notvalidmatrixfile'] = 'これは有効な.matrixファイルではありません。';
$string['matrixfilenotfound'] = '有効な.matrixファイルが選択されていません。';
$string['invalidjson'] = 'これは有効な.matrixファイルではありません: JSONコンテンツを構文解析できません。';
$string['jsonmissingvars'] = 'これは有効な.matrixファイルではありません: 「framework」または「framework name」がありません。';
$string['manuallyremovematrices'] = 'インストールディレクトリ「 %s 」を削除できません。';
$string['changeframeworkproblems'] = 'あなたはフレームワークを変更できません。次のページには前のフレームワークと関連付けられたエビデンスがあります:';
$string['accessdeniednoframework'] = 'このコレクションはスマートエビデンスページを表示できません。これには以下のいずれかの理由が考えられます:
<ul>
<li>スマートエビデンスプラグインがインストールまたは有効にされていない。</li>
<li>あなたが属しているインスティテューションではスマートエビデンスが許可されていない。</li>
<li>このコレクションにはスマートエビデンスフレームセットがない。</li>
<li>このコレクションにページが存在しない。</li>
</ul>';
$string['firstviewlink'] = 'コレクションの<a href="%s">最初のページ</a>に移動してください。';
$string['noframeworkselected'] = 'なし';
$string['matrixpointupdated'] = 'スマートエビデンスが更新されました。';
$string['matrixpointinserted'] = 'スマートエビデンスが追加されました。';
$string['standard'] = '標準';
$string['standarddesc'] = 'このエビデンスに該当する標準を選択してください。あなたは標準を検索するためボックスに入力できます。';
$string['annotationclash'] = 'この標準のページにはすでにアノテーションがあります。';
$string['needtoactivate'] = 'アノテーションプラグインを有効にする必要があります。あなたのサイト管理者にご相談ください。';
$string['studentannotation'] = 'アノテーション:';
$string['assessment'] = '評価';
$string['assessments'] = '評価';
$string['begun'] = '評価準備完了';
$string['incomplete'] = '標準に合致しない';
$string['partialcomplete'] = '標準に一部合致する';
$string['completed'] = '標準に合致する';
$string['usedincollections'] = 'コレクションで使用済み';
$string['selfassess'] = '自己評価';
$string['uploadframeworkdesc2'] = 'JSONエンコード済みの.matrixファイルをアップロードしてください。マークアップの例に関して<a href="https://git.mahara.org/mahara/mahara/-/blob/%s/test/behat/upload_files/example.matrix">Mahara git repository</a>、個別のコンポーネントの説明に関して<a href="%s">Maharaマニュアル</a>をご覧ください。';
$string['savematrix'] = 'マトリクスをアップロードする';
$string['frameworkmissing'] = 'フレームワークは見つかりませんでした。';
$string['activeframework'] = 'フレームワーク有効化';
$string['displaystatusestitle'] = '評価ステータスを表示する';
$string['displaystatusestitledetail'] = '表示したい評価ステータスを決定してください。';
$string['sumofstatuses'] = 'ステータス合計';
$string['upgradeplugin'] = 'これらの設定を有効にするにはSmartEvidenceプラグインをアップグレードする必要があります。';
$string['noannotation'] = 'ページ「 %s 」には標準エレメント「 %s 」のアノテーションがありません。';
$string['addannotation'] = '標準「 %s 」のアノテーションをページ「 %s 」に追加する';
$string['assessmenttypecount'] = '標準エレメントを含むページ数';
$string['tabledesc'] = '以下、コレクションのスマートエビデンスマトリクスの構造です。';
$string['standardbegin'] = '標準セクションの先頭';
$string['uncollapsesection'] = '標準「 %s 」のテーブルセクションを表示するには選択してください。';
$string['collapsespecific'] = '%s を折りたたむ';
$string['collapseframework'] = 'スマートエビデンスフレームワークを折りたたむ';
$string['collapsesection'] = '標準「 %s 」のテーブルセクションを秘匿するには選択してください。';
$string['collapsedsection'] = 'この標準のテーブルセクションは秘匿されています。';
$string['gonextpages'] = 'スマートエビデンスマトリクスのコレクションのページをさらに表示するには「次へ」ボタンをクリックしてください。';
$string['goprevpages'] = 'スマートエビデンスマトリクスのコレクションの前のページを表示するには「前へ」ボタンをクリックしてください。';
$string['headerelements'] = 'カラムヘッダ: 標準エレメント';
$string['headerreadyforassessmentcount'] = 'カラムヘッダ: 評価準備完了の標準エレメントを含むページ数';
$string['headernotmatchcount'] = 'カラムヘッダ: 未完了の標準エレメントを含むページ数';
$string['headerpartiallycompletecount'] = 'カラムヘッダ: 一部完了済み標準エレメントを含むページ数';
$string['headercompletedcount'] = 'カラムヘッダ: 完了済み標準エレメントを含むページ数';
$string['headercountfor'] = 'カラムヘッダ: %s 標準エレメントを含むページ数';
$string['headerpage'] = 'カラムヘッダ: ページタイトル';
$string['headerrow'] = '行ヘッダ: 標準エレメント';
$string['showelementdetails'] = '標準エレメント詳細を表示するには選択してください。';
$string['statusdetail'] = 'ページ「 %s 」: %s';
$string['copyframework'] = 'コピーするフレームワークを選択する';
$string['copyexistingframework'] = '既存のフレームワークをコピーする';
$string['editframework'] = '編集するフレームワークを選択する';
$string['editsavedframework'] = '保存済みフレームワークを編集する';
$string['editdescription1'] = '編集できるにはフレームワークが無効およびコレクションで現在使用されていない必要があります。';
$string['editdescription2'] = 'フレームワークを編集した場合、保存データが変更されます。';
$string['copyframeworkdescription'] = 'あなたはインストール済みフレームワークすべてをコピーおよび新しいフレームワークファイルのベースとして使用できます。';
$string['successmessage'] = 'あなたのフレームワークが送信されました。';
$string['titledesc'] = 'タイトルは短くしてください。スマートエビデンスページおよびフレームワーク選択メニューに表示されます。';
$string['instdescription'] = 'このスマートエビデンスフレームワークを使用できるインスティテューションを選択するか、すべてのインスティテューションがアクセスできるようにします。';
$string['frameworktitle'] = 'あなたのフレームワークのタイトル';
$string['defaultdescription'] = 'あなたのフレームワークの説明';
$string['descriptioninfo'] = 'フレームワークを説明する詳細情報を記述してください。あなたはシンプルなHTMLを使用できます。';
$string['selfassessed'] = '自己評価';
$string['evidencestatuses'] = 'エビデンスステータス';
$string['evidencedesc'] = 'フレームワークの一部がどのように完了しているか示す異なる状態に名称を付けてください。次の4つのオプションがあります: エビデンスの送信を示す「開始」、他の3つは評価ステータスです。';
$string['evidenceroles'] = 'エビデンスロール';
$string['Begun'] = '開始';
$string['Incomplete'] = '未完了';
$string['Partialcomplete'] = '一部完了';
$string['Completed'] = '完了';
$string['standards'] = '標準';
$string['shortnamestandard'] = 'このカテゴリの短い名称です (最大半角100文字)。';
$string['titlestandard'] = 'このカテゴリのタイトルです (最大半角255文字)。';
$string['descstandard'] = 'スマートエビデンスページの標準にカーソルを合わせた際に表示される説明です。シンプルなHTMLがサポートされています。';
$string['descstandarddefault'] = 'この標準カテゴリの説明';
$string['standardid'] = '標準ID';
$string['standardiddesc'] = 'ここでは整数を指定してください。';
$string['standardiddesc1'] = 'この標準エレメントが属する標準を選択してください。';
$string['standardelements'] = '標準エレメント';
$string['standardelement'] = '標準エレメント';
$string['standardelementdesc'] = 'スマートエビデンスページの標準にカーソルを合わせた際に表示される説明です。シンプルなHTMLがサポートされています。';
$string['standardelementdefault'] = '標準エレメントの説明';
$string['elementid'] = 'エレメントID';
$string['elementiddesc'] = 'これはこの標準エレメントのIDです。階層を表示するため連続する数字が使用されます。';
$string['invalidjsonineditor'] = '現在のフォームには無効なJSONを含みます。ページをスクロールダウンしてエラー詳細を確認してください。';
$string['validjson'] = '現在のフォームコンテンツは有効であり送信できます。';
$string['collapseform'] = '%s フォームを折りたたむ';
$string['collapse'] = '折りたたむ';
$string['expand'] = '広げる';
$string['expandform'] = '%s フォームを広げる';
$string['moveright'] = '右に移動する';
$string['moverightspecific'] = '%s を右に移動する';
$string['moveleft'] = '左に移動する';
$string['moveleftspecific'] = '%s を左に移動する';
$string['addstandard'] = '標準を追加する';
$string['addstandardelement'] = '標準エレメントを追加する';
$string['addspecific'] = '%s を追加する';
$string['deletelast'] = '最後を削除する';
$string['deleteall'] = 'すべてを削除する';
$string['deleteallspecific'] = 'すべての %s を削除する';
$string['deleteallstandardelements'] = 'すべての標準エレメントを削除する';
$string['selfassesseddescription'] = '評価をスタッフに限定するか、ポートフォリオの作成者も自己評価できるようにするか選択してください。';
$string['standardsdescription'] = 'あなたのフレームワークを構成するカテゴリを作成してください。あなたはそれぞれのカテゴリに個々の標準エレメントおよびサブエレメントを割り当てできます。少なくとも1つのカテゴリが必要です。';
$string['standardelementsdescription'] = 'コンテンツを関連付けるできる個々の標準エレメント (記述子) を作成してください。必要に応じて「親エレメントID」オプションを使用してそれらを階層的に並べ替えてください。';
$string['parentelementid'] = '親エレメントID';
$string['parentelementdesc'] = '階層内でエレメントを現在の標準エレメントの下に置きたい場合、親として選択してください。';
$string['jsondatanotsubmitted'] = 'あなたのフォームデータはデータベースに送信されませんでした。あなたが入力した情報を別のファイルに保存した後、フォームをリフレッシュして再度試すか、「アップロード」タブを使用して直接JSONをアップロードしてください。';
$string['editor'] = 'エディタ';
$string['Management'] = '管理';
$string['all'] = 'すべて';
$string['removestandardorelementconfirm'] = '本当にこのアイテムを削除してもよろしいですか? あなたがこのアイテムを削除した場合、関連する標準エレメントも削除されます。';
$string['noframeworkfoundondb'] = 'データベースにフレームワークは見つかりませんでした。';
$string['missingparamframeworkid'] = 'フレームワークIDのパラメータがありません。';
$string['missingrecordsdb'] = 'データベースに次のレコードが見つかりませんでした: %s';
$string['delete'] = '%s を削除する';
$string['everyone'] = 'すべての人';
$string['selfassessmatrixfileneedsstudentrole'] = 'バージョン2の自己評価フレームワークでは「学生」ロールが定義されている必要があります。自己評価を機能させるため、このロールには「title:Student」および「mahara_roles:["member"]」を含む必要があります。';
$string['Any'] = 'すべて';
$string['frameworkeditalertwarning'] = 'このフレームワークはポートフォリオで使用されます。あなたが変更を加えた場合、ポートフォリオに影響して新しい情報が表示されます。本当に続けてもよろしいですか?';
$string['frameworkeditwarning'] = 'あなたはポートフォリオで使用されているフレームワークを編集しています。あなたがこのフォームで実施した変更はそれらのポートフォリオに反映されます。小さな変更であれば問題ありません。しかし、より大きな変更を加える場合、代わりにフレームワークをコピーすることの検討をお勧めします。';
$string['frameworkinactivenotice'] = 'このフレームワークは現在無効です。';
