attendance-managementa(勤怠管理アプリ）
環境構築
Dockerビルド
　1.git clone git@github.com:Estra-Coachtech/laravel-docker-template.git
　2.cd coachtech/laravel/attendance-management
　3.DockerDesktopアプリを立ち上げる
　4.docker-compose up -d --build

Laravel環境構築
  1.docker-compose exec php bash
  2.composer install
  　Fortify（ログイン・登録機能）はインストール済みです。  
    もし再インストールが必要な場合は以下を実行：
     docker-comopose exec php bash
     composer require laravel/fortify
     php artisan vendor:publish --provider="Laravel\Fortify\FortifyServiceProvider"
  3.「.env.example」ファイルを 「.env」ファイルに命名を変更。または、新しく.envファイルを作成
  4..envに以下の環境変数を追加
      DB_CONNECTION=mysql
      DB_HOST=mysql
      DB_PORT=3306
      DB_DATABASE=laravel_db
      DB_USERNAME=laravel_user 
      DB_PASSWORD=laravel_pass
  5.アプリケーションキーの作成
   php artisan key:generate
  6.マイグレーションの実行
   php artisan migrate
  7.シーディングの実行
   php artisan db:seed

使用技術(実行環境)
 ・PHP8.3.0
 ・Laravel8.83.27
 ・MySQL8.0.26

 ER図
 <img width="1920" height="1032" alt="スクリーンショット 2025-12-20 141554" src="https://github.com/user-attachments/assets/72e892d6-1b21-4bba-9ef8-50016fa34a07" />


 
