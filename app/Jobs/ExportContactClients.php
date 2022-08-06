<?php

namespace App\Jobs;

use App\Repositories\ClientRepository;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Imtigger\LaravelJobStatus\Trackable;
use JeroenDesloovere\VCard\VCard;

class ExportContactClients implements ShouldQueue {

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Trackable;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 86000;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 1;

    /**
     * @var User
     */
    public $user;

    /**
     * Abills constructor.
     *
     * @param \App\User   $user
     */
    public function __construct(User $user) {
        $this->user = $user;
        $this->prepareStatus();
        $this->update(['input' => $this->user->id]);
    }

    /**
     * @param  ClientRepository  $clientRepository
     */
    public function handle(ClientRepository $clientRepository) {
        $f = fopen('php://memory', 'w');
        $phones = [];
        $clients = $clientRepository->findAllByAttributes(['user_id' => $this->user->id]);
        foreach ($clients as $client) {
            if (empty($client->phone)) {
                continue;
            }
            $vcard = new VCard();
            // add personal data
            $vcard->addName("Intelekt", str_replace('_', '*', $client->login));
            $vcard->addCompany('Intelekt');
            $hasPhone = false;
            foreach (explode(';', $client->phone) as $phone) {
                if (in_array($phone, $phones)) {
                    continue;
                }
                $hasPhone = true;
                $vcard->addPhoneNumber('+'.$phone, 'WORK');
                $phones[] = $phone;
            }
            $vcard->addLabel('Intelekt');
            if ($hasPhone) {
                fputs($f, $vcard->getOutput());
            }
        }

        $filename = "Clients-" . date('Y-m-d') . ".vcf";
        // Move back to beginning of file
        fseek($f, 0);

        // Set headers to download file rather than displayed
        header('Content-Type: text/vcf');
        header('Content-Disposition: attachment; filename="' . $filename . '";');

        //output all remaining data on a file pointer
        fpassthru($f);
    }
}
