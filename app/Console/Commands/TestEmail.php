<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\BukuBaruMail;
use App\Models\Buku;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test pengiriman email notifikasi buku baru';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        // Ambil buku pertama sebagai contoh
        $buku = Buku::first();
        
        if (!$buku) {
            $this->error('Tidak ada data buku di database!');
            return 1;
        }

        $this->info("Mengirim email ke: {$email}");
        $this->info("Buku: {$buku->judul_buku}");
        
        try {
            Mail::to($email)->send(new BukuBaruMail($buku));
            $this->info('Email berhasil dikirim!');
            return 0;
        } catch (\Exception $e) {
            $this->error('Gagal mengirim email: ' . $e->getMessage());
            return 1;
        }
    }
}
