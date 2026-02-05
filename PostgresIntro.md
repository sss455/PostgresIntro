## PostgreSQL徹底入門 第4版<br>インストールから機能・仕組み、アプリ作り、管理・運用まで

### Chapter 1 PostgreSQLについて知ろう
* 1.1 データベースとは
* 1.2 PostgreSQLの歴史
* 1.3 WindowsユーザーのためのPostgreSQL
* 1.4 PostgreSQL公式Webサイトの歩き方

### Chapter 2 インストール（Windows編／Linux編）
* 2.1 インストールの準備
* 2.2 Windowsへのインストール
* 2.3 LinuxへのYumによるインストール
* 2.4 PostgreSQLの起動
* 2.5 サーバーの自動起動
* 2.6 PostgreSQL操作入門

### Chapter 3 WindowsでPostgreSQLを使う～かんたんpgAdminマニュアル
* 3.1 pgAdmin 4
* 3.2 サーバーの追加
* 3.3 データベースの構築
* 3.4 データの編集
* 3.5 管理コマンドの実行

### Chapter 4 SQL入門
* 4.1 RDBMSを操作するための言語─SQL
* 4.2 psql
* 4.3 DDL（CREATE/DROP）
* 4.4 DML（INSERT/SELECT/UPDATE/DELETE）
* 4.5 DML（SELECTのオプション）
* 4.6 DDL（インデックスと制約）
* 4.7 トランザクション
* 4.8 パラレルクエリ
* 4.9 その他のSQLコマンド

### Chapter 5 PHPでPostgreSQLを使う～PHPアプリケーションの作成（1）
* 5.1 開発環境のセットアップ
* 5.2 データベースプログラムを書いてみよう

### Chapter 6 PHPでPostgreSQLを使う～PHPアプリケーションの作成（2）
* 6.1 SNSアプリケーションを作ってみよう
* 6.2 ユーザー登録とログイン処理
* 6.3 タイムラインの表示
* 6.4 投稿の書き込み処理／削除処理
* 6.5 ログアウト処理
* 6.6 フォロー／アンフォロー機能
* 6.7 コメント機能
* 6.8 退会処理
* 6.9 まとめ

### Chapter 7 PostgreSQLの仕組みを理解する
* 7.1 PostgreSQLのプロセス
* 7.2 PostgreSQLのデータベースファイル

### Chapter 8 PostgreSQLをきちんと使う
* 8.1 日本語の扱い
* 8.2 チェックサム
* 8.3 PostgreSQLの起動と停止
* 8.4 設定──postgresql.conf

### Chapter 9 PostgreSQLをセキュアに使う
* 9.1 ネットワークからのアクセス制御
* 9.2 ユーザーによるアクセス制御
* 9.3 データベースオブジェクトへのアクセス制御
* 9.4 通信の暗号化

### Chapter 10 PostgreSQLの動作状況を把握する
* 10.1 ログの監視
* 10.2 PostgreSQLから得られる情報
* 10.3 OSの情報

### Chapter 11 PostgreSQLをメンテナンスする
* 11.1 VACUUM
* 11.2 統計情報の解析
* 11.3 インデックス
* 11.4 クラスタ化
* 11.5 テーブル／インデックスの肥大化対策
* 11.6 実行計画
* 11.7 PostgreSQLのバージョンアップ

### Chapter 12 PostgreSQLのバックアップとリストア
* 12.1 論理バックアップと物理バックアップ
* 12.2 論理バックアップ
* 12.3 オフライン物理バックアップ
* 12.4 オンライン物理バックアップ

### Chapter 13 レプリケーションを使う
* 13.1 レプリケーションとは
* 13.2 ストリーミングレプリケーション環境の構築
* 13.3 さまざまなレプリケーションの機能
* 13.4 レプリケーションの運用

---

**postgresユーザーでログイン**
```
postgres=# psql -U postgres
ユーザー postgres のパスワード:
```
<br>

なぜ`psql`と設定したパスワードで入れないかというと、デフォルトでユーザーにPCにユーザー名が設定されてしまうから。
勝手に<ユーザー名>が指定される。設定したパスワードを入力すると認証エラーになる。（<ユーザー名>を登録してないので当前）
```
psql
ユーザー 010159_numoto のパスワード:

psql: エラー: "localhost"(::1)、ポート5432のサーバーへの接続に失敗しました: FATAL:  ユーザー"010159_numoto"のパスワード認証に失敗しました
````

<br>

````
> psql --help
psql は PostgreSQL の対話型ターミナルです。

使い方:
  psql [オプション]... [データベース名 [ユーザー名]]

一般的なオプション:
  -c, --command=コマンド   単一の(SQLまたは内部)コマンドを一つだけ実行して終了
  -d, --dbname=DBNAME      接続先データベース名
  -f, --file=FILENAME      ファイルからコマンドを読み込んで実行後、終了
  -l(エル), --list         使用可能なデータベース一覧を表示して終了
  -v, --set=, --variable=名前=値
                           psql 変数 '名前' に '値' をセット
                           (例: -v ON_ERROR_STOP=1)
  -V, --version            バージョン情報を表示して終了
  -X, --no-psqlrc          初期化ファイル (~/.psqlrc) を読み込まない
  -1 (数字の1), --single-transaction
                           (対話形式でない場合)単一のトランザクションとして実行
  -?, --help[=options]     このヘルプを表示して終了
      --help=commands      バックスラッシュコマンドの一覧を表示して終了
      --help=variables     特殊変数の一覧を表示して終了

入出力オプション:
  -a, --echo-all           スクリプトから読み込んだ入力をすべて表示
  -b, --echo-errors        失敗したコマンドを表示
  -e, --echo-queries       サーバーへ送信したコマンドを表示
  -E, --echo-hidden        内部コマンドが生成した問い合わせを表示
  -L, --log-file=FILENAME  セッションログをファイルに書き込む
  -n, --no-readline        拡張コマンドライン編集機能(readline)を無効にする
  -o, --output=FILENAME    問い合わせの結果をファイル (または |パイプ)に送る
  -q, --quiet              静かに実行 (メッセージなしで、問い合わせの出力のみ)
  -s, --single-step        シングルステップモード (各問い合わせごとに確認)
  -S, --single-line        単一行モード (行末でSQLコマンドを終端)

出力フォーマットのオプション
  -A, --no-align           桁揃えなしのテーブル出力モード
      --csv                CSV(カンマ区切り)テーブル出力モード
  -F, --field-separator=文字列
                           桁揃えなし出力時のフィールド区切り文字
                           (デフォルト: "|")
  -H, --html               HTML テーブル出力モード
  -P, --pset=変数[=値]     表示オプション '変数' を '値' にセット
                           (\pset コマンドを参照)
  -R, --record-separator=文字列
                           桁揃えなし出力におけるレコード区切り文字
                           (デフォルト: 改行)
  -t, --tuples-only        行のみを表示
  -T, --table-attr=TEXT    HTMLテーブルのタグ属性をセット (width, border等)
  -x, --expanded           拡張テーブル出力に切り替える
  -z, --field-separator-zero
                           桁揃えなし出力のフィールド区切りをバイト値の0に設定
  -0, --record-separator-zero
                           桁揃えなし出力のレコード区切りをバイト値の0に設定

接続オプション:
  -h, --host=HOSTNAME      データベースサーバーのホストまたはソケット
                           ディレクトリ
  -p, --port=PORT          データベースサーバーのポート番号
  -U, --username=USERNAME  データベースのユーザー名
  -w, --no-password        パスワード入力を要求しない
  -W, --password           パスワードプロンプトの強制表示(本来は自動的に表示)

詳細はpsqlの中で"\?"(内部コマンドの場合)または"\help"(SQLコマンドの場合)
をタイプするか、PostgreSQLドキュメント中のpsqlのセクションを参照してください。

バグは<pgsql-bugs@lists.postgresql.org>に報告してください。
PostgreSQL ホームページ: <https://www.postgresql.org/>
````

<br>

### Chapter 2 インストール（Windows編／Linux編）
* 2.6 PostgreSQL操作入門
#### 2.6.1 ユーザーの作成

