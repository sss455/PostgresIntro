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
<br><br>



---

### Chapter 1 PostgreSQLについて知ろう
#### 1.1 データベースとは
##### 1.1.1 データベースの役割
* データの管理
* トランザクション管理
* 同時実行制御
* セキュリティ機構
* 障害回復管理

#### 1.2 PostgreSQLの歴史
* 1986年　　：POSTGRES
* 1995年　　：Postgres95
* 1996年以降：PostgreSQL

**表1.1 メジャーバージョンごとに追加された主な機能**
`...一旦省略...`

#### 1.3 WindowsユーザーのためのPostgreSQL
PostgreSQLのWindwos版パッケージには、Windowsユーザー向けに次のような機能拡張が施されている。

* **Windows用のインストーラが用意されている。**
　PostgreSQLを管理するGUIツール「pgAdmin4」が同梱されている。
* **WindowsのサービスにPostgreSQLを登録できる**
* **PostgreSQLが出力するログをイベントログに書きだすことができる**
<br>

#### 1.4 PostgreSQL公式Webサイトの歩き方
公式サイト
https://www.postgresql.org/

公式サイト上部の各メニュータブの概要
* **About（https://www.postgresql.org/about/）**
　`...一旦省略...`
* **Download（https://www.postgresql.org/download/）**
　`...一旦省略...`
* **Documentation（https://www.postgresql.org/docs/）**
　`...一旦省略...`
* **Community（https://www.postgresql.org/community/）**
　`...一旦省略...`
* **Developers（https://www.postgresql.org/developer/）**
　`...一旦省略...`
* **Donate（https://www.postgresql.org/donate/）**
　`...一旦省略...`
* **YOur account（https://www.postgresql.org/account/）**
　`...一旦省略...`
<br>


### Chapter 2 インストール（Windows編／Linux編）
#### 2.1 インストールの準備
#### 2.2 Windowsへのインストール
インストール先が以下であることを前提とする。
`C:\Program Files\PostgreSQL\11(18)`
<br>

##### 2.2.2 one click installerのダウンロード
PostgreSQLのインストーラとバイナリをダウンロードする。
https://www.enterprisedb.com/downloads/postgres-postgresql-downloads
⇒ postgresql-11.2-2-windows-x64.exe
　※バージョンが11.2の場合
<br>


##### 2.2.3 PostgreSQLのインストール
**1. インストーラの起動**
　「postgresql-11.2-2-windows-x64.exe」を「管理者として実行」する。
**2. インストールディレクトリの選択**
　デフォルトのまま。`C:\Program Files\PostgreSQL\11(18)`
**3. インストールするコンポーネントの選択**
デフォルトで以下の4つのコンポーネントすべてにチェックが入っている。特に変更する必要はない。
| コンポーネント | 説明
|--|--
| PostgreSQL Server  | PostgreSQLの本体
| pgAdmin 4          | PostgreSQLのGUI管理ツール
| Stack Builder      | スタックビルダ。<br>PostgreSQLに関連するツールやドライバー、Webアプリケーション、Web開発用ソフトウェアなどを追加インストールする際に使う。
| Command Line Tools | PostgreSQLのクライアントライブラリやツール群が収められている。<br>「PostgreSQL Server」や「pgAdmin 4」をインストールする場合はこれもインストールする。
 
 **4. データディレクトリの選択**
　データを格納するディレクトリ<font color="red">「データベースクラスタ」</font>を選択する
　デフォルトのまま。`C:\Program Files\PostgreSQL\11(18)\data`
**5. パスワードの設定**
　スーパーユーザー（postgres）のパスワードを設定する。
　**【COLUMN】インストーラが自動生成したアカウントの管理について**
　`...一旦省略...`
　　・<u>パスワードを変更したい場合</u>
　　　　net user *ユーザー名* *パスワード*
　　・<u>パスワードを変更したい場合</u>
　　　　net user *ユーザー名* /DELETE
**6. ポート番号の設定**
デフォルトのまま。`5432`
**7. ロケールの設定**
　`...一旦省略...`
　※ロケールを「C」に指定して無効にすることを推奨。
**8. インストール情報の確認**
**9. インストール開始**
**10. インストール完了**
　「Launch Stack Builder at exit?」にチェックを入れてFinishボタンを押すと、その後スタックビルダが起動する。
　スタックビルダはインストールした後からでも起動できる。詳細については次項で説明。
<br>


**表2.1 インストール後のディレクトリ構成**
| ディレクトリ／ファイル     | 説明
|--|--
| bin\                     | PostgreSQLのサーバー及びクライアントプログラム
| data\                    | <font color="red">データベースクラスタ</font>
| debug_symbols\           | `...一旦省略...`
| doc\                     | 
| include\                 | 
| installer\               | 
| libs\                    | 
| pgAdmin4\                | 
| scripts\                 | 
| share\                   | 
| pg_env.bat               | 
| uninstall-postgresql.exe | アンインストーラ

<br>
以下の表は、binフォルダー配下にインストールされた、<br>
PostgreSQLの「サーバーコマンド」「クライアントコマンド」のコマンドの一部。
<br><br>

**表2.2 PostgreSQLの主なサーバーコマンドとクライアントコマンド**
| コマンド       | 説明
|--|--
| clusterdb     | `...一旦省略...`
| createdb      | 
| createuser    | 
| dropdb        | 
| dropuser      | 
| initdb        | 
| pg_conroldata | 
| pg_ctl        | 
| pg_dump       | 
| pg_dumpall    | 
| pg_restore    | 
| postgres      | 
| psql          | 
| vacuumdb      | 

<br><br>

##### 2.2.4 スタックビルダによるソフトウェアのインストール
<font color="red">スタックビルダ</font>では、以下をインストールすることができる。
* PostgreSQLに関連するツール
* ドライバー
* Webアプリケーション
* Web開発用ソフトウェア

※PostgreSQLのみを使用する場合には、他のソフトウェアをインストールする必要はない。

**1. スタックビルダの起動**
　・「スタートメニュー」⇒「PostgreSQL XX」⇒「Application Stack Builder」を "管理者として実行" する。

**2. PostgreSQLの選択**
　・ソフトウェアをインストールするPostgreSQLを選択する。
　　`「PostgreSQL XX（x64）on port 5432」`

**3. ソフトウェアの選択**
　・インストールするソフトウェアを選択する。
　・ソフトウェアの一覧は全画面で選択したPostgreSQLの設定に応じてダウンロードされる。

**図2.13 スタックビルダでインストールできるソフトウェアの一覧**
```
 

...一旦省略...
 
 
```
　とりあえず以下にチェック。
　・Npgsql vX.X.X-X　　` .NETデータドライバ `
　・PostGIS X.X Bundle for PostgreSQL XX（64 bit）vX.X.X　　` PostGIS `

**4. ダウンロードの開始**
　・前画面で選択したソフトウェアが表示される。
　・ダウンロードディレクトリを選択する。
　　デフォルトではユーザーの一時ディレクトリ。`C:\Users\{ユーザー名}\Downloads`
　・「次へ」ボタンをクリックすると、ダウンロードが開始される。

**5. インストールの開始**
　・「次へ」ボタンをクリックすると、各ソフトウェアのインストーラが起動する。
　・インストーラに従ってインストールする。

**6. インストールの完了**
　・「終了」ボタンをクリックしてインストーラを終了する。
<br>


##### 2.2.5 パスの設定
　コマンドプロンプトからPostgreSQLのコマンドを実行できるように、「環境変数PATH」を設定する。
　**・[PATH]変数を新規作成する場合**
　　　変数名：「PATH」
　　　変数値：「%PATH%; C:\Program Files\PostgreSQL\XX\bin」
　**・既存の[PATH]変数に追加する場合**
　　　変数値：「; C:\Program Files\PostgreSQL\XX\bin」を最後に追加
<br>


##### 2.2.6 アンインストール
・「コントロールパネル」⇒「プログラム」⇒「プログラムのアンインストール」を開く。
・「PostgreSQL XX」をアンインストールする。
・スタックビルダでインストールしたソフトウェアは別途アンインストールする必要がある。
・データベースクラスタが不要な場合は、`C:\Program Files\PostgreSQL\11(18)\data` も手動で削除する。
<br>

#### 2.3 LinuxへのYumによるインストール
<br>

#### 2.4 PostgreSQLの起動
ここまででインストールは終了したが、<u>この段階ではまだPostgreSQLサーバーは起動していない</u>。
<font color="red">※Windowsにインストールした場合は初期化も終えているので、以降は読み飛ばしても構わない。</font>

PostgreSQLを起動するには、次の手順を実行する。
1. データベースクラスタの初期化
2. サーバーの設定
3. サーバーの起動
4. サーバーの停止

以降、これらの手順について説明していく。
<br>

##### 2.4 1 データベースクラスタの作成
<font color="red">データベースクラスタ</font>とは、PostgreSQLが管理するデータを実際に記録するための領域。
実際には、PCにディレクトリが作成され、その下にPostgreSQLが管理する様々なファイルが作成される。
1つのデータベースクラスタ内には、複数のデータベースを作成できる。
また、データベースクラスタには、データベース情報やユーザー情報など、すべてのデータベースに共通のデータも格納される。

この領域を事前に作成しておかないと、PostgreSQLサーバーを起動させることができない。
PostgreSQLでは`initdbコマンド`を使ってデータベースクラスタを作成できる。

initdbを実行すると、以下のデータベースが作成される。

| データベース | 説明
|--|--
| template1 | テンプレートとして機能するデータベース。<br>ユーザーがデータベースを作成しようとすると、template1がテンプレートとして使われ、template1の内容を引き継ぐデータベースが作成される。<br>今後作成するデータベースに共通のテーブルなどを引き継がせたい場合は、template1にテーブルを作っておくことで自動的にそのテーブルを作成させることができる。
| template0 | テンプレートとして機能するデータベース。<br>initdb実行直後の template1と同じもの。<br>template0は書き込みができないため、常に最初の状態が保たれる。<br>template1に色々と手を入れていて、新しく作成するデータベースにtemplate1の内容を引き継がせたくない場合は、template0を元に新しいデータベースを作成できる。
| postgres  | デフォルトの接続先のデータベース。<br>デフォルトのログイン先のデータベースとして使われるものなので、ここにユーザーが使用するためのデータを新たに格納してはいけない。

<br>

##### 2.4.2 サーバーの設定
　`...一旦省略...`
<br>

##### 2.4.3 サーバーの起動／停止
　・起動：`pg_ctl start`
・停止：`pg_ctl stop`
<br><br>


#### 2.5 サーバーの自動起動
##### 2.5.1 Windowsでの自動機能
　`...一旦省略...`
##### 2.5.2 Linuxでの自動機能
　`...一旦省略...`
<br><br>


#### 2.6 PostgreSQL操作入門
ここからは、実際にPostgreSQLの機能の概要を一通り試していく。
※以降の操作は、postgresユーザーで実行する。

##### 2.6.1 ユーザーの作成
initdb直後は、スーパーユーザーしかいない。（postgresユーザー）
このため、まずは「一般ユーザー」を作成する。
ユーザーに対しては、次の権限を設定することができる。
1. スーパーユーザー権限
2. データベース作成権限
3. ユーザー作成権限

ユーザーを作成するには、`createuserコマンド`を実行する。
ここでは、「testuser」という全ての権限を持たないユーザーを作成する。
```
> createuser --interactive testuser -U postgres
新しいロールをスーパーユーザーにしますか？ (y/n)n
新しいロールに対してデータベースを作成する権限を与えますか？ (y/n)n
新しいロールに対して別のロールを作成する権限を与えますか？ (y/n)n
パスワード:
```
<br>

##### 2.6.2 データベースの作成
次は、ユーザーが自分のデータを格納するためのデータベースを新たに作成する必要がある。
データベースを作成するには、`createdbコマンド`を使う。
ここでは、「testdb」というデータベースを作成する。
```
> createdb -O testuser testdb -U postgres
パスワード:
```
<font color="blue">-Oオプション</font>を使い、データベースの所有者としてtestuserを指定している。

データベースが作成されたかどうかを確認するには、`psqlコマンド`を使う。
```
psql -l -U postgres
ユーザー postgres のパスワード:

                                                                     データベース一覧
   名前    |  所有者  | エンコーディング | ロケールプロバイダー |      照合順序      | Ctype(変換演算子)  | ロケール | ICUルール: |     アクセス権限
-----------+----------+------------------+----------------------+--------------------+--------------------+----------+------------+-----------------------
 postgres  | postgres | UTF8             | libc                 | Japanese_Japan.932 | Japanese_Japan.932 |          |            |
 template0 | postgres | UTF8             | libc                 | Japanese_Japan.932 | Japanese_Japan.932 |          |            | =c/postgres          +
           |          |                  |                      |                    |                    |          |            | postgres=CTc/postgres
 template1 | postgres | UTF8             | libc                 | Japanese_Japan.932 | Japanese_Japan.932 |          |            | =c/postgres          +
           |          |                  |                      |                    |                    |          |            | postgres=CTc/postgres
 testdb    | testuser | UTF8             | libc                 | Japanese_Japan.932 | Japanese_Japan.932 |          |            |
(4 行)
```
<br>

##### 2.6.3 データベースへのログイン
作成したtestdbにログインする。
ログインをするときにも`psqlコマンド`を使う
```
> psql testdb -U postgres
ユーザー postgres のパスワード:

psql (18.1)
"help"でヘルプを表示します。

testdb=#
```




<br><br><br><br>


### Chapter 3 WindowsでPostgreSQLを使う～かんたんpgAdminマニュアル
#### 3.1 pgAdmin 4
#### 3.2 サーバーの追加
#### 3.3 データベースの構築
#### 3.4 データの編集
```
INSERT INTO item VALUES (100, 'ガム', 110);
INSERT INTO item VALUES (101, 'グミ', 100);
INSERT INTO item VALUES (102, 'そばぼうろ', 150);

SELECT * FROM item WHERE price > 100 ORDER BY price;
```

#### 3.5 管理コマンドの実行

### Chapter 4 SQL入門
#### 4.1 RDBMSを操作するための言語─SQL
**SQL**は、大きく<u>次の3つ</u>に分かれます。
| 種類 | 説明
|--|--
| **DDL** | データを<font color="red">定義</font>するコマンド。<br>テーブルなどのオブジェクトを作成するためのコマンド群。
| **DML** | データを<font color="red">操作</font>するコマンド。<br>データの挿入／更新／削除などを行うためのコマンド群。
| **DCL** | データを<font color="red">制御</font>するコマンド。<br>トランザクション関連のコマンドが含まれる。


##### 4.2 psql
PostgreSQLでSQLを実行するには、psqlというSQLインタプリタプログラムを利用する。


##### 4.2.1 psqlの起動
・psqlコマンドでデータベースに接続する方法
　` $sql {データベース名} {データベースユーザー名} `

**＜表4.1 pqslの主なオプション＞**
| オプション | 説明
|--|--
| -l               | 他のオプションと併用しないで指定すると、<font color="red">データベースの一覧</font>を表示する<br>データベースに接続したままにならず、コマンドプロンプトに戻る。
| -c *｛コマンド｝*   | <font color="red">引数で指定したSQLコマンドを実行</font>し、結果を表示する。<br>データベースに接続島ママにならず、コマンドプロンプトに戻る。
| -f *｛ファイル名｝* | 引数で指定した<font color="red">ファイルの中身をSQLとして実行</font>する。<br>データベースに接続島ママにならず、コマンドプロンプトに戻る。
| -p *｛ポート番号｝* | 接続するPostgreSQLの<font color="red">ポート番号</font>を指定する。
| -h *｛ホスト名｝*   | 接続するPostgreSQLの<font color="red">ホスト名</font>を指定する。

<br>

##### 4.2.2 データベースへの接続
```
$ psql template1 postgres

template1=#
```

```
$psql testdb testuser

testdb=>
```
**＜最後のプロンプトの違い＞**
・**=#** ：接続したユーザーが<font color="red">スーパーユーザー</font>である
・**=>** ：接続したユーザーが<font color="red">一般ユーザー</font>である
<br>

#### 4.2.3 psqlのバックスラッシュコマンド
**＜表4.2 よく使われるバックスラッシュコマンド＞**
| バックスラッシュコマンド | 説明
|--|--
| **\\?**     | <font color="red">バックスラッシュコマンドの一覧</font>を表示する。
| **\q**      | psqlを<font color="red">終了</font>する。
| **\l**      | <font color="red">データベースの一覧</font>を表示する。
| **\dn**     | <font color="red">スキーマの一覧</font>を表示する。
|             | 
| **\d**      | <font color="red">テーブル、インデックス、シーケンス、ビューの一覧</font>を表示する。
| **\dt**     | <font color="red">テーブルの一覧</font>を表示する。
| **\di**     | <font color="red">インデックスの一覧</font>を表示する。
| **\ds**     | <font color="red">シーケンスの一覧</font>を表示する。
| **\dv**     | <font color="red">ビューの一覧</font>を表示する。
|             | 
| **\dS**     | <font color="red">システムテーブルの一覧</font>を表示する
| **\du**     | データベースの<font color="red">ユーザーの一覧</font>を表示する
| **\df**     | <font color="red">関数の一覧</font>を表示する
|             | 
| **\h**      | <font color="red">SQLヘルプ</font>を表示する
| **\r**      | <font color="red">入力途中のクエリをリセット</font>する。
| **\timing** | <font color="red">SQL実行時間計測表示のON／OFF</font>を切り替える

<br>

##### 4.3 DDL（CREATE/DROP）
<mark>**DDL**</mark>は<U>データ定義文</u>とも呼ばれ、<u>オブジェクトを作成するSQLコマンド</u>を指します。
PostgreSQLでは、CREATEやDROPで始まるコマンド群が該当します。

##### 4.3.1 スキーマの作成（CREATE SCHEMA）
データベースの中には<font color="red">「スキーマ」</font>という名前空間があります。
テーブルなどのオブジェクトはスキーマの下に置かれます。<br><br>

**データベース作成時点では、次の<u>6つのスキーマ</u>が存在します。**
| スキーマ名 | 説明
|--|--
| **information_shema** | インフォメーションスキーマ
| **pg_catalog**        | システムカタログ
| **pg_toast**          | TOAST
| **pg_toast_temp_1**   | TOAST用の一時スキーマ
| **pt_temp_1**         | 一時テーブル用のスキーマ
| **public**            | 通常利用可能なスキーマ

<br>

**現在優先されているスキーマを確認** 
```
testdb=> SELECT current_schema();
 current_schema
----------------
 public
(1 行)
```
<br>

新しくスキーマを作成するには、<font color="red">CREATE SCHEMAコマンド</font>を利用します。
構文：` CREATE SCHEMA {スキーマ名}; `
```
testdb=> CREATE SCHEMA testuser;
CREATE SCHEMA
```
<u>優先されるスキーマの順</u>は、以下のコマンドで確認できる。

```
testdb=> SHOW search_path;
   search_path
-----------------
 "$user", public
(1 行)

testdb=> SELECT current_schema();
 current_schema
----------------
 testuser
(1 行)
```
**$user**はデータベースのユーザー名となる。
したがって、標準ではユーザー名と同じスキーマが優先され、その次にpublicスキーマとなる。
<br>


##### 4.3.2 スキーマの削除（DROP SCHEMA）
作成したスキーマを削除するには、<font color="red">DROP SCHEMAコマンド</font>を実行する。
構文：` DROP SCHEMA {スキーマ名} `
構文：` DROP SCHEMA {スキーマ名} CASCADE ` 
※スキーマを削除するには、スキーマ内のオブジェクトをすべて削除しておく必要がある。
　ただし、<U>CASCADEオプション</u>を付けることで、スキーマ内のオブジェクトも含めて削除される。
<br>

##### 4.3.3 テーブルの作成（CREATE TABLE）
<font color="red">CREATE TABLEコマンド</font>は、テーブルを作成するSQLコマンド。
テーブルを作成するには次の情報が必要。
* テーブル名
* 列名
* データ型

**＜表4.3 PostgreSQLで利用できる主なデータ型＞**
| 型名 | サイズ | 説明
|--|--|--
| **数値型**||
| $\quad$SMALINT                  | 2バイト           | `...一旦省略...`
| $\quad$<mark>INTEGER</mark>     | 4バイト           | `...一旦省略...`
| $\quad$BIGINT                   | 8バイト           | `...一旦省略...`
| $\quad$<mark>NUMERIC</mark>     | 可変長            | ユーザー指定の制度
| $\quad$REAL                     | 4バイト           | `...一旦省略...`
| $\quad$DOUBLE PRECISION         | 8バイト           | `...一旦省略...`
| $\quad$<mark>SERIAL</mark>      | 4バイト           | 自動増分整数
| $\quad$BIGSERIAL                | 8バイト           | 自動増分整数
| **文字型**|| 
| $\quad$<mark>CHAR(n)</mark>                  | 固定長            | n文字分の長さの固定長
| $\quad$<mark>VARCHAR(n)</mark>               | 可変長            | 最大n文字の長さの可変長
| $\quad$<mark>TEXT</mark>                     | 可変長            | 文字数に上限のない可変長
| **日付／時間型**||
| $\quad$TIME WITH TIME ZONE      | 12バイト          | 時分秒（タイムゾーン付き）
| $\quad$TIME                     | 8バイト           | 時分秒（タイムゾーンなし）
| $\quad$TIMESTAMP WITH TIME ZONE | 8バイト           | 年月日時分秒（タイムゾーン付き）
| $\quad$<mark>TIMESTAMP</mark>   | 8バイト           | 年月日時分秒（タイムゾーンなし）
| $\quad$INTERVAL                 | 16バイト          | 年月日時分秒の間隔
| **論理値型**|| 
| $\quad$<mark>BOOLEAN</mark>     | 1バイト           | 真偽値（TRUE／FALSE）
| **列挙型** || 
| $\quad$<mark>ENUM</mark>        | 4バイト           | 事前に定義された値の順序付き集合
| **幾何型** || 
| $\quad$POINT                    | 16バイト          | `...一旦省略...`
| $\quad$LINE                     | 32バイト          | `...一旦省略...`
| $\quad$LSEG                     | 32バイト          | `...一旦省略...`
| $\quad$BOX                      | 32バイト          | `...一旦省略...`
| $\quad$PATH                     | 16 16nバイト      | `...一旦省略...`
| $\quad$POLYGON                  | 40 + 16nバイト    | `...一旦省略...`
| $\quad$CIRCLE                   | 24バイト          | `...一旦省略...`
| **バイナリ列データ型** || 
| $\quad$<mark>BYTEA</mark>       | 1 or 4＋バイナリ長 | 可変長のバイナリ列
| **ネットワークアドレス型** || 
| $\quad$CIDR                     | 7 or 19バイト     | IPv4およびIPv6ネットワーク
| $\quad$INET                     | 7 or 19バイト     | IPv4またはIPv6ホスト／ネットワーク
| $\quad$MACADDR                  | 6バイト           | MACアドレス
| **ビットデータ型** || 
| $\quad$BIT(n)                   | nビット           | 固定長のビット列
| $\quad$BIT VARYING(N)           | 可変長            | 最大nビットの可変長

構文：
```
CREATE TABLE テーブル名 (列名 データ型[, 列名 データ型 ...] );
CREATE TABLE テーブル名 AS 検索問合せ ──────────────────────────────── 検索結果からテーブルを作成する場合
```
実行例：
```
testdb=> CREATE TABLE meibo (
testdb(>     id      SERIAL,  -- ID番号
testdb(>     name    TEXT,    -- 氏名
testdb(>     zip     CHAR(8), -- 郵便番号
testdb(>     address TEXT,    -- 住所
testdb(>     birth   DATE,    -- 誕生日
testdb(>     sex     BOOLEAN  -- 性別（TRUE：男性、FALSE：女性）
testdb(> );
CREATE TABLE
```
※SERIAL型は、シーケンスという機能を内部的に利用しており、ここでは自動的にid列に対応したシーケンスが作成されている。


##### 4.3.4  テーブルの削除（DROP TABLE）
構文：`DOROP TABLE {テーブル名};`


##### 4.3.5 シーケンスの作成（CREATE SEQUENCE）
<font color="red">シーケンス</font>は、連番を発生させるオブジェクト。
```
構文：
　CREATE SEQUENCE {シーケンス名} [INCREMENT [BY] 増分値]
  　  [MINVALUE 最小値] [MAXVALUE 最大値]
  　  [START 開始値];
```
※オプションを指定しなかった場合、連番の値は1から始まり、1ずつ増加します。

シーケンスの作成後に<u>値を操作</u>するには、次の<u>専用関数</u>を利用する。
| 専用関数                             | 説明
|--|--
| nextval( '*シーケンス名*' )          | シーケンスを進め、新しい値を取り出す。
| currval( '*シーケンス名*' )          | 直近に nextval() で得られた値を取り出す。
| &nbsp;setval( '*シーケンス名*', 値 ) | シーケンス値を設定する。


##### 4.3.6 シーケンスの削除（DROP SEQUENCE）
構文：`DROP SEQUENCE {シーケンス名};`


<br><br>


#### 4.4 DML（INSERT/SELECT/UPDATE/DELETE）
<font color="red"><b>DML</b></font>はデータ操作分とも呼ばれる、データを操作するためのSQL。
テーブルに対してデータの 挿入／更新／削除／検索 といった操作を実行する。


##### 4.4.1 挿入（INSERT）


##### 4.4.2 検索（SELECT）
**＜表4.4 集約関数＞**
| 関数名        | 説明
|--|--
| **count**    | 検索結果の件数
| **max**      | 最大値
| **min**      | 最小値
| **avg**      | 平均値
| **sum**      | 合計
| **stddev**   | 標準偏差
| **variance** | 分散
| **boo_land** | &nbsp;すべてTRUEならTRUE
| **bool_or**  | 1つでもTRUEならTRUE
| **every**    | bool_andと同じ

**＜表4.5 数値を計算する関数＞**
| 関数名         | 説明
|--|--
| **pow(x, y)** | xのy乗
| **abx(n)**    | nの絶対値
| **pi()**      | 円周率


**＜表4.6 文字列を扱う関数＞**
| 関数名                        | 説明
|--|--
| **char_length(A)**           | Aの文字数を返す
| **substring(A FROMbx fory)** | Aの x文字目から y文字目を抽出する
| **lower(A)**                 | Aをすべて小文字に変換する

**＜表4.7 データーベースの状態を取得する関数＞**
| 関数名        | 説明
|--|--
| **version()**                  | PostgreSQLのバージョンを返す
| **pg_postmaster_start_time()** | サービスの起動時刻をケアす
| **pg_current_logfile()**       | 現在利用されているログファイル名を返す

<br>

#### 4.4.3 更新（UPDATE)


#### 4.4.4 削除（DELETE)

<br>


#### 4.5 DML（SELECTのオプション）
SELECTコマンドのさまざまなオプション

#### 4.5.1 SELECT...AS


#### 4.5.2 LIMIT...OFFSET


#### 4.5.3 GROUP BY／HAVING


#### 4.5.4 JOIN


#### 4.5.5 副問合せ（サブクエリ）
$\quad$**① <u>ターゲットリストにサブクエリを用いる例</u>**
$\quad$$\quad$` SELECT name, (SELECT email FROM email WHERE meibo.id email.id) FROM meibo; `

$\quad$**② <u>FROM句にサブクエリを用いる例</u>**
$\quad$$\quad$` SELECT name, birth FROM ( SELECT * FROM meibo ORDER BY birth LIMIT 3 ) AS m ORDER BY birth DESC; `
$\quad$$\quad$※FROM句に用いたサブクエリの結果に対して名前を付ける必要があるためAS句を用いている。

$\quad$**③ <u>WHERE句にサブクエリを用いる例</u>**
$\quad$$\quad$` SELECT name FROM meibo WHERE birth = (SELECT max(birth) FROM meibo); `

<br>


#### 4.6 DDL（インデックスと制約）
テーブルには、データ以外にインデックスや制約などを定義できます。
#### 4.6.1 インデックスとは
<font color="red">インデックス</font>は、主にデータベースの検索を高速化するために使われる仕組み。

■インデックス使用時の注意点
* データの挿入／更新／削除などのパフォーマンスが低下する
* 列の値の重複度が大きくなるほど、その効果が薄くなる。<br>BOOLEAN型のように、TRUE／FALSEしかないデータにインデックスを作成するのは効果的ではない。


#### 4.6.2 インデックスの作成（CREATE INDEX）
インデックスを作成するには<font color="red">CREATE INDEXコマンド</font>を実行する
```
構文：
　CREATE [UNIQUE] INDEX インデックス名 
　　　ON テーブル名 [USING メソッド名] (列名, [,列名 ...]);
```
※**UNIQUE指定**を付けると、その列に重複する値が入らないUNIQUEインデックスとなる。
　（重複値のある列に対してUNIQUEインデックスを作成することはできない）


#### 4.6.3 インデックスの削除（DROP INDEX）
構文：` DROP INDEX インデックス名; `
　　　※UNIQUEインデックスを削除すると、ユニーク制約も解除されるので注意。

**[COLUMUN] インデックスの種類**
<font color="red">USING句</font>には、インデックスのタイプ（メソッド）を指定する。

**＜PostgreSQLで利用できるメソッド＞**
| 種類    | 説明
|--|--
| B-tree  | <font color="red">一般的なデータ型</font>において効率的 **（デフォルト）**
| ハッシュ | <font color="red">等価比較</font>に効果的
| GiST    | <font color="red">配列型</font>や<font color="red">幾何型</font>に効果的
| GIN     | <u>全文検索用の</u><font color="red">転置索引</font>として効果的
| SP-GiST | <font color="red">独自のデータ型利用</font>に効果的
| BRIN    |<font color="red"> 逐次データ</font>を扱う場合に効果的

※幾何型のデータを扱うなど特別な場合を除いて、<font color="red">大抵はB-treeを選択</font>すればよい。

<br>

#### 4.6. 


<br>

#### 4.6. 


<br>

#### 4.6. 


<br>

#### 4.6. 


<br>

#### 4.7 トランザクション
#### 4.8 パラレルクエリ
#### 4.9 その他のSQLコマンド



### Chapter 5 PHPでPostgreSQLを使う～PHPアプリケーションの作成（1）
#### 5.1 開発環境のセットアップ
##### 5.1.5 ビルトインウェブサーバーの起動
```
> cd C:\Users\010159_numoto\Prac\PostgresPrac\PostgresIntro\mytest\item\public_html
> php -S localhost:8080
[Tue Feb 10 09:10:20 2026] PHP 8.5.2 Development Server (http://localhost:8080) started
[Tue Feb 10 09:10:30 2026] [::1]:55286 Accepted
[Tue Feb 10 09:10:30 2026] [::1]:55286 [200]: GET /phpinfo.php
[Tue Feb 10 09:10:30 2026] [::1]:55286 Closing
[Tue Feb 10 09:10:30 2026] [::1]:60646 Accepted
[Tue Feb 10 09:10:31 2026] [::1]:60646 [404]: GET /favicon.ico - No such file or directory
[Tue Feb 10 09:10:31 2026] [::1]:60646 Closing
```
次のアドレスのアクセス
`hhttp://localhost:8080/phpinfo.php`
<br><br>


#### 5.2 データベースプログラムを書いてみよう
##### 5.2.1 データベースとテーブルの作成
次のようなデータベースを作成する。（前章で作成済み）
* データベース名： pgadmin
* テーブル名　　： item
* ユーザー名　　： postgres
* パスワード　　： 設定したパスワード


```sql
-- テーブルの作成
CREATE TABLE item (
    id    integer PRIMARY KEY,
    name  text    NOT NULL,
    price integer,
    CONSTRAINT price_check_constraint CHECK (price > 0)
);
```
```sql
-- データの登録
INSERT INTO item VALUES(1, 'オレンジジュース', 120);
INSERT INTO item VALUES(2, 'チョコ', 　　　　　 30);
INSERT INTO item VALUES(3, 'カキ氷',          100);
INSERT INTO item VALUES(4, 'レモンティー',    300);
INSERT INTO item VALUES(5, 'チーズケーキ',    550);
```


<br>

### Chapter 6 PHPでPostgreSQLを使う～PHPアプリケーションの作成（2）
#### 6.1 SNSアプリケーションを作ってみよう
#### 6.2 ユーザー登録とログイン処理
#### 6.3 タイムラインの表示
#### 6.4 投稿の書き込み処理／削除処理
#### 6.5 ログアウト処理
#### 6.6 フォロー／アンフォロー機能
#### 6.7 コメント機能
#### 6.8 退会処理
#### 6.9 まとめ

### Chapter 7 PostgreSQLの仕組みを理解する
#### 7.1 PostgreSQLのプロセス
#### 7.2 PostgreSQLのデータベースファイル

### Chapter 8 PostgreSQLをきちんと使う
#### 8.1 日本語の扱い
#### 8.2 チェックサム
#### 8.3 PostgreSQLの起動と停止
#### 8.4 設定──postgresql.conf

### Chapter 9 PostgreSQLをセキュアに使う
#### 9.1 ネットワークからのアクセス制御
#### 9.2 ユーザーによるアクセス制御
#### 9.3 データベースオブジェクトへのアクセス制御
#### 9.4 通信の暗号化

### Chapter 10 PostgreSQLの動作状況を把握する
#### 10.1 ログの監視
#### 10.2 PostgreSQLから得られる情報
#### 10.3 OSの情報

### Chapter 11 PostgreSQLをメンテナンスする
#### 11.1 VACUUM
#### 11.2 統計情報の解析
#### 11.3 インデックス
#### 11.4 クラスタ化
#### 11.5 テーブル／インデックスの肥大化対策
#### 11.6 実行計画
#### 11.7 PostgreSQLのバージョンアップ

### Chapter 12 PostgreSQLのバックアップとリストア
#### 12.1 論理バックアップと物理バックアップ
#### 12.2 論理バックアップ
#### 12.3 オフライン物理バックアップ
#### 12.4 オンライン物理バックアップ

### Chapter 13 レプリケーションを使う
#### 13.1 レプリケーションとは
#### 13.2 ストリーミングレプリケーション環境の構築
#### 13.3 さまざまなレプリケーションの機能
#### 13.4 レプリケーションの運用








<br><br><br><br>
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

