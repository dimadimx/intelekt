<?php

namespace App\Console\Commands;

use danog\MadelineProto\API;
use Illuminate\Console\Command;

class Telegram extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:auth';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'auth telegram';

    /**
     * @var string
     */
    private $cookieFile = 'framework/cache/telegram';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        // Если файл с сессией уже существует, использовать его
        if(file_exists( storage_path($this->cookieFile) ) ) {
            $madeline = new API( storage_path($this->cookieFile) );
            // Запросить код с помощью консоли
//            $code = 35973;//readline('Enter the code you received: ');
//            $madeline->complete_phone_login($code);
        } else {
            // Иначе создать новую сессию
            $madeline = new API(storage_path($this->cookieFile), [
                'app_info' => [
                    'api_id' => 999552,
                    'api_hash' => 'f4693905c15b2868f6682e9df5a13cf9',
                ]
            ]);

            // Задать имя сессии
            $madeline->session = storage_path($this->cookieFile);

            // Принудительно сохранить сессию
            $madeline->serialize();

            // Начать авторизацию по номеру мобильного телефона
            $madeline->phone_login( '+380509853357' );
            // Запросить код с помощью консоли
            $code = readline('Enter the code you received: ');
            $madeline->complete_phone_login($code);
        }

        $settings = array(
            'peer' => "@IntelektWorkBot", //название_канала, должно начинаться с @, например @breakingmash
            'offset_id' => 0,
            'offset_date' => 0,
            'add_offset' => 0,
            'limit' => 10, //Количество постов, которые вернет клиент
            'max_id' => 0, //Максимальный id поста
            'min_id' => 0, //Минимальный id поста - использую для пагинации, при  0 возвращаются последние посты.
            //'hash' => []
        );

        $data = $madeline->messages->getHistory($settings);

        echo '<pre>';
        print_r($data);
        echo '</pre>';

        return null;
    }
}
