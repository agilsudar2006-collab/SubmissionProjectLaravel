<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function inner()
    {
        $data = Peminjaman::join(
            'anggota',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->join(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->select(
            'anggota.nama',
            'buku.judul_buku as judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return view('join.inner', compact('data'));
    }

    public function left()
    {
        $data = Anggota::leftJoin(
            'peminjaman',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->select(
            'anggota.nama',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return view('join.left', compact('data'));
    }


    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    // 5. With Count
    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }

    //API Inner Join
    public function apiInner()
    {
        $data = Peminjaman::join(
            'anggota',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->join(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->select(
            'anggota.nama',
            'buku.judul_buku as judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    //API Left Join
    public function apiLeft()
    {
        $data = Anggota::leftJoin(
            'peminjaman',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->select(
            'anggota.nama',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    //API Right Join
    public function apiRight()
    {
        $data = Peminjaman::rightJoin(
            'anggota',
            'peminjaman.anggota_id',
            '=',
            'anggota.id'
        )
        ->leftJoin(
            'buku',
            'peminjaman.buku_id',
            '=',
            'buku.id'
        )
        ->select(
            'anggota.nama',
            'buku.judul_buku as judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    //API Anggota Aktif
    public function apiAktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return response()->json($data);
    }

    //API Jumlah Peminjaman
    public function apiJumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json($data);
    }
}
