<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengajuanMagangRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check() && auth()->user()->role === 'pelamar';
    }

    public function rules()
    {
        return [
            // Data Pribadi
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before:today',
            'alamat_lengkap' => 'required|string|max:500',
            'nomor_telepon' => 'required|string|regex:/^[0-9+\-\s]+$/|max:20',
            'email_aktif' => 'required|email|max:255',
            'nomor_identitas' => 'required|string|max:20',

            // Upload Documents
            'file_cv' => 'required|file|mimes:pdf,doc,docx|max:5120', // 5MB
            'file_surat_pengantar' => 'required|file|mimes:pdf|max:2048', // 2MB
        ];
    }

    public function messages()
    {
        return [
            // Data Pribadi
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'nomor_telepon.regex' => 'Format nomor telepon tidak valid.',
            'email_aktif.required' => 'Email aktif wajib diisi.',
            'email_aktif.email' => 'Format email tidak valid.',
            'nomor_identitas.required' => 'Nomor identitas wajib diisi.',

            // Upload Documents
            'file_cv.required' => 'File CV wajib diunggah.',
            'file_cv.mimes' => 'CV harus berformat PDF, DOC, atau DOCX.',
            'file_cv.max' => 'Ukuran file CV maksimal 5MB.',
            'file_surat_pengantar.required' => 'Surat pengantar wajib diunggah.',
            'file_surat_pengantar.mimes' => 'Surat pengantar harus berformat PDF.',
            'file_surat_pengantar.max' => 'Ukuran file surat pengantar maksimal 2MB.',
        ];
    }

    public function attributes()
    {
        return [
            'nama_lengkap' => 'nama lengkap',
            'tempat_lahir' => 'tempat lahir',
            'tanggal_lahir' => 'tanggal lahir',
            'alamat_lengkap' => 'alamat lengkap',
            'nomor_telepon' => 'nomor telepon',
            'email_aktif' => 'email aktif',
            'nomor_identitas' => 'nomor identitas',
            'file_cv' => 'CV',
            'file_surat_pengantar' => 'surat pengantar',
        ];
    }
}