<?php

use App\Models\Kerjasama;
use App\Models\LampiranKerjasama;
use App\Models\Pic;
use App\Models\RealisasiKegiatan;

test('can create a kerjasama record', function () {
    $kerjasama = Kerjasama::factory()->create([
        'tipe' => 'MoU',
        'judul_kerjasama' => 'Nota Kesepahaman Universitas dengan Mitra A',
        'mitra' => 'Mitra A',
        'status' => 'proses',
    ]);

    expect($kerjasama->judul_kerjasama)->toBe('Nota Kesepahaman Universitas dengan Mitra A');
    expect($kerjasama->tipe)->toBe('MoU');
    expect($kerjasama->status)->toBe('proses');
});

test('a kerjasama can have multiple lampirans', function () {
    $kerjasama = Kerjasama::factory()->create();

    LampiranKerjasama::factory()->create([
        'kerjasama_id' => $kerjasama->id,
        'nama_lampiran' => 'Dokumen Utama.pdf',
    ]);

    LampiranKerjasama::factory()->create([
        'kerjasama_id' => $kerjasama->id,
        'nama_lampiran' => 'Adendum I.pdf',
    ]);

    expect($kerjasama->lampirans)->toHaveCount(2);
    expect($kerjasama->lampirans->first()->nama_lampiran)->toBe('Dokumen Utama.pdf');
    expect($kerjasama->lampirans->last()->nama_lampiran)->toBe('Adendum I.pdf');
});

test('moa can be linked to parent mou', function () {
    $mou = Kerjasama::factory()->create([
        'tipe' => 'MoU',
        'judul_kerjasama' => 'MoU Induk Universitas',
    ]);

    $moa = Kerjasama::factory()->create([
        'tipe' => 'MoA',
        'parent_id' => $mou->id,
        'judul_kerjasama' => 'PKS Kerjasama Magang',
    ]);

    expect($moa->parent->judul_kerjasama)->toBe('MoU Induk Universitas');
    expect($mou->subKerjasamas)->toHaveCount(1);
    expect($mou->subKerjasamas->first()->judul_kerjasama)->toBe('PKS Kerjasama Magang');
});

test('child model factories create valid kerjasama relationships by default', function () {
    $pic = Pic::factory()->create();
    $realisasi = RealisasiKegiatan::factory()->create();
    $lampiran = LampiranKerjasama::factory()->create();

    expect($pic->kerjasama)->toBeInstanceOf(Kerjasama::class);
    expect($realisasi->kerjasama)->toBeInstanceOf(Kerjasama::class);
    expect($lampiran->kerjasama)->toBeInstanceOf(Kerjasama::class);
});

test('it automatically populates size and mime type from storage when saving lampiran', function () {
    \Illuminate\Support\Facades\Storage::fake('local');

    $kerjasama = Kerjasama::factory()->create();

    // Create a fake file in local storage with content so it has physical size
    $fakeFile = \Illuminate\Http\UploadedFile::fake()->createWithContent('dokumen_rahasia.pdf', 'Isi dokumen rahasia yang sangat penting.');
    $filePath = \Illuminate\Support\Facades\Storage::disk('local')->putFile('lampiran-kerjasama', $fakeFile);

    $lampiran = LampiranKerjasama::create([
        'kerjasama_id' => $kerjasama->id,
        'nama_lampiran' => 'Dokumen Rahasia',
        'file_path' => $filePath,
    ]);

    expect($lampiran->file_size)->toBeGreaterThan(0);
    expect($lampiran->mime_type)->toBe('application/pdf');
});

test('stats overview widget calculates correct metrics', function () {
    // MoU Active
    \App\Models\Kerjasama::factory()->count(3)->create(['tipe' => 'MoU', 'status' => 'aktif']);

    // Moa Proses
    \App\Models\Kerjasama::factory()->count(2)->create(['tipe' => 'MoA', 'status' => 'proses']);

    // MoA Active expiring in 15 days (critical)
    \App\Models\Kerjasama::factory()->create([
        'tipe' => 'MoA',
        'status' => 'aktif',
        'tanggal_berakhir' => \Carbon\Carbon::now()->addDays(15),
    ]);

    // MoA Active expiring in 100 days (non-critical)
    \App\Models\Kerjasama::factory()->create([
        'tipe' => 'MoA',
        'status' => 'aktif',
        'tanggal_berakhir' => \Carbon\Carbon::now()->addDays(100),
    ]);

    // Active but already expired should not be counted as critical follow-up.
    \App\Models\Kerjasama::factory()->create([
        'tipe' => 'MoA',
        'status' => 'aktif',
        'tanggal_berakhir' => \Carbon\Carbon::now()->subDay(),
    ]);

    $widget = new \App\Filament\Widgets\KerjasamaStatsOverview;
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getStats');
    $method->setAccessible(true);
    $stats = $method->invoke($widget);

    // Total MoU: 3
    expect($stats[0]->getValue())->toBe(3);
    // Total MoA: 2 (proses) + 1 (expiring 15d) + 1 (expiring 100d) + 1 (expired) = 5
    expect($stats[1]->getValue())->toBe(5);
    // Kerja Sama Aktif: 3 (MoU) + 1 (expiring 15d) + 1 (expiring 100d) + 1 (expired) = 6
    expect($stats[2]->getValue())->toBe(6);
    // Kritis (<= 90 days): 1 (expiring 15d)
    expect($stats[3]->getValue())->toBe(1);
});

test('monthly chart widget returns correct monthly counts', function () {
    $year = \Carbon\Carbon::now()->year;
    \App\Models\Kerjasama::factory()->create([
        'tipe' => 'MoU',
        'tanggal_mulai' => \Carbon\Carbon::create($year, 5, 15),
    ]);

    $widget = new \App\Filament\Widgets\KerjasamaMonthlyChart;
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getData');
    $method->setAccessible(true);
    $data = $method->invoke($widget);

    // May is the 5th month (index 4 in labels 'Jan', 'Feb', 'Mar', 'Apr', 'Mei'...)
    expect($data['datasets'][0]['data'][4])->toBe(1);
    expect($data['datasets'][0]['data'][0])->toBe(0);
});

test('mitra category chart widget counts correct categories', function () {
    \App\Models\Kerjasama::factory()->count(2)->create(['kategori_mitra' => 'pemerintah']);
    \App\Models\Kerjasama::factory()->count(3)->create(['kategori_mitra' => 'swasta']);

    $widget = new \App\Filament\Widgets\MitraCategoryChart;
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getData');
    $method->setAccessible(true);
    $data = $method->invoke($widget);

    expect($data['datasets'][0]['data'][0])->toBe(2);
    expect($data['datasets'][0]['data'][1])->toBe(3);
});

test('kerjasama status chart widget counts correct statuses', function () {
    \App\Models\Kerjasama::factory()->count(2)->create(['status' => 'aktif']);
    \App\Models\Kerjasama::factory()->count(4)->create(['status' => 'proses']);

    $widget = new \App\Filament\Widgets\KerjasamaStatusChart;
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getData');
    $method->setAccessible(true);
    $data = $method->invoke($widget);

    expect($data['datasets'][0]['data'][0])->toBe(2);
    expect($data['datasets'][0]['data'][1])->toBe(4);
});

test('recent kerjasama widget query returns latest records', function () {
    \App\Models\Kerjasama::factory()->count(10)->create();

    $widget = new \App\Filament\Widgets\RecentKerjasamaWidget;
    $query = $widget->table(\Filament\Tables\Table::make($widget))->getQuery();

    expect($query->get())->toHaveCount(5);
});

test('expiring kerjasama widget query returns only active records expiring in 90 days', function () {
    // Expiring in 30 days - active
    \App\Models\Kerjasama::factory()->create([
        'status' => 'aktif',
        'tanggal_berakhir' => \Carbon\Carbon::now()->addDays(30),
    ]);

    // Expiring in 100 days - active
    \App\Models\Kerjasama::factory()->create([
        'status' => 'aktif',
        'tanggal_berakhir' => \Carbon\Carbon::now()->addDays(100),
    ]);

    // Expired yesterday - active
    \App\Models\Kerjasama::factory()->create([
        'status' => 'aktif',
        'tanggal_berakhir' => \Carbon\Carbon::now()->subDay(),
    ]);

    // Expiring in 30 days - proses
    \App\Models\Kerjasama::factory()->create([
        'status' => 'proses',
        'tanggal_berakhir' => \Carbon\Carbon::now()->addDays(30),
    ]);

    $widget = new \App\Filament\Widgets\ExpiringKerjasamaWidget;
    $query = $widget->table(\Filament\Tables\Table::make($widget))->getQuery();

    expect($query->get())->toHaveCount(1);
});

test('ended kerjasama widget query returns only records with berakhir status', function () {
    \App\Models\Kerjasama::factory()->count(2)->create([
        'status' => 'berakhir',
        'tanggal_berakhir' => \Carbon\Carbon::now()->subDays(30),
    ]);

    \App\Models\Kerjasama::factory()->create([
        'status' => 'aktif',
        'tanggal_berakhir' => \Carbon\Carbon::now()->subDays(30),
    ]);

    \App\Models\Kerjasama::factory()->create([
        'status' => 'proses',
        'tanggal_berakhir' => \Carbon\Carbon::now()->addDays(30),
    ]);

    $widget = new \App\Filament\Widgets\EndedKerjasamaWidget;
    $query = $widget->table(\Filament\Tables\Table::make($widget))->getQuery();

    expect($query->get())->toHaveCount(2);
    expect($query->pluck('status')->unique()->values()->all())->toBe(['berakhir']);
});

test('can render single kerjasama profile to pdf successfully', function () {
    $kerjasama = Kerjasama::factory()->create([
        'judul_kerjasama' => 'Kerjasama Riset Kecerdasan Buatan',
        'nomor_dokumen' => 'SPK-900/AI/2026',
    ]);

    \App\Models\Pic::factory()->create([
        'kerjasama_id' => $kerjasama->id,
        'nama' => 'Budi Santoso',
        'jenis_pic' => 'internal',
    ]);

    \App\Models\RealisasiKegiatan::factory()->create([
        'kerjasama_id' => $kerjasama->id,
        'judul_kegiatan' => 'Workshop Kickoff',
        'anggaran' => 15000000,
    ]);

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.profil', ['kerjasama' => $kerjasama]);
    $output = $pdf->output();

    expect($output)->not->toBeEmpty();
});

test('can render multiple kerjasama report table to pdf successfully', function () {
    Kerjasama::factory()->count(3)->create();

    $kerjasamas = Kerjasama::all();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.laporan', ['kerjasamas' => $kerjasamas]);
    $output = $pdf->output();

    expect($output)->not->toBeEmpty();
});
