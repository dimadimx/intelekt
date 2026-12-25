<?php

namespace App\Console\Commands;

use App\Support\MadelineProto;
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
        $session = storage_path($this->cookieFile);
        $hasSession = file_exists($session);

        return MadelineProto::run($session, !$hasSession, function (API $madeline) use ($hasSession) {
            if (!$hasSession) {
                $madeline->serialize();

                MadelineProto::await($madeline->phoneLogin('+380509853357'));
                $code = readline('Enter the code you received: ');
                MadelineProto::await($madeline->completePhoneLogin($code));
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

            $data = MadelineProto::await($madeline->messages->getHistory($settings));

            print_r($data);

            return null;
        });
    }
}
