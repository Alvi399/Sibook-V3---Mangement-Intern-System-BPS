import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';
import { motion } from 'motion/react';
import { ArrowLeft, BookOpen, Link as LinkIcon, CheckCircle, ChevronDown } from 'lucide-react';

const PARTNER_UNIVERSITIES = [
    "Universitas Brawijaya",
    "Institut Teknologi Sepuluh Nopember",
    "Universitas Airlangga",
    "Universitas Negeri Surabaya",
    "Universitas 17 Agustus 1945",
    "Politeknik Statistika STIS",
    "Politeknik Negeri Jember",
    "UPN \"Veteran\" Jawa Timur",
    "Universitas Telkom",
    "UIN Sunan Ampel Surabaya",
    "Universitas Bhayangkara Surabaya",
    "Universitas Jember",
    "Universitas Muhammadiyah Malang",
    "Universitas Muhammadiyah Surabaya",
    "Universitas Muhammadiyah Jember",
    "Universitas Muhammadiyah Sidoarjo",
    "Universitas Muhammadiyah Gresik",
    "Universitas Islam Malang",
    "Universitas Islam Negeri Maulana Malik Ibrahim",
    "Universitas Negeri Malang",
    "Universitas Wijaya Kusuma Surabaya",
    "Universitas Ciputra",
    "Universitas Kristen Petra",
    "Universitas Katolik Widya Mandala",
    "Politeknik Negeri Malang",
    "Politeknik Elektronika Negeri Surabaya",
    "Lainnya"
];

export default function PermohonanMagang() {
  const { flash, errors: pageErrors } = usePage<any>().props;

  // BUG5 FIX: wire up Inertia useForm so the form actually submits
  const { data, setData, post, processing, errors, wasSuccessful, reset } = useForm({
    nama: '',
    asal_universitas: '',
    program_studi: '',
    no_whatsapp: '',
    email: '',
    tanggal_mulai: '',
    tanggal_selesai: '',
    link_cv: '',
    link_proposal: '',
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post('/permohonan-magang', {
      onSuccess: () => reset(),
    });
  };

  const inputClass = "w-full bg-cream border-[2.5px] border-ink p-4 font-mono text-sm focus:outline-none focus:bg-white focus:shadow-[3px_3px_0_#2C1F14] transition-all";
  const errorClass = "text-[10px] font-mono font-bold text-terra mt-1";

  return (
    <div className="bg-cream min-h-screen text-ink font-mono selection:bg-terra selection:text-cream flex flex-col">
      <Head title="Permohonan Magang" />

      {/* Navbar */}
      <nav className="sticky top-0 z-50 flex justify-between items-center w-full px-6 md:px-10 py-6 bg-cream border-b-[2.5px] border-ink">
        <div className="font-instrument italic text-3xl font-bold text-ink">
          Si<span className="not-italic">book</span>
        </div>
        <Link href="/" className="flex items-center gap-2 font-bold uppercase tracking-widest text-xs hover:text-terra transition-colors px-4 py-2 border-[2.5px] border-transparent hover:border-ink hover:bg-ink/5">
          <ArrowLeft size={16} />
          Kembali
        </Link>
      </nav>

      {/* Main Content */}
      <main className="flex-1 max-w-4xl mx-auto w-full px-6 py-12 md:py-20">
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          className="flex flex-col gap-10"
        >
          <header className="border-b-[3px] border-ink pb-6">
            <h1 className="text-4xl md:text-6xl font-instrument italic font-bold">Permohonan Magang</h1>
            <p className="font-mono text-sm font-bold text-steel mt-4 tracking-widest uppercase">
              REKRUTMEN &amp; ADMINISTRASI MAHASISWA MAGANG BPS
            </p>
          </header>

          {/* Flash success */}
          {flash?.success && (
            <motion.div
              initial={{ opacity: 0, y: -10 }}
              animate={{ opacity: 1, y: 0 }}
              className="flex items-center gap-3 bg-sage/10 border-[2.5px] border-sage text-ink px-6 py-4"
            >
              <CheckCircle size={20} className="text-sage shrink-0" />
              <p className="font-mono text-sm font-bold">{flash.success}</p>
            </motion.div>
          )}

          {flash?.error && (
            <div className="bg-terra/10 border-[2.5px] border-terra text-terra px-6 py-4 font-mono text-sm font-bold mb-8 shadow-hard-sm">
              <p>{flash.error}</p>
            </div>
          )}

          {/* Flash error from validation */}
          {pageErrors?.error && (
            <div className="bg-terra/10 border-[2.5px] border-terra text-terra px-6 py-4 font-mono text-sm font-bold mb-8 shadow-hard-sm">
              <p>{pageErrors.error}</p>
            </div>
          )}

          <form className="bg-card border-[3px] border-ink shadow-hard p-6 md:p-12" onSubmit={handleSubmit}>
            <div className="flex flex-col gap-8">

              {/* Nama & Institusi */}
              <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div className="flex flex-col gap-2">
                  <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">
                    Nama Lengkap <span className="text-terra">*</span>
                  </label>
                  <input
                    type="text"
                    value={data.nama}
                    onChange={e => setData('nama', e.target.value)}
                    placeholder="Contoh: Budi Santoso"
                    required
                    className={inputClass}
                  />
                  {errors.nama && <p className={errorClass}>{errors.nama}</p>}
                </div>
                <div className="flex flex-col gap-2">
                  <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">
                    Asal Universitas / Institusi <span className="text-terra">*</span>
                  </label>
                  <div className="relative group">
                    <select
                      value={data.asal_universitas}
                      onChange={e => setData('asal_universitas', e.target.value)}
                      required
                      className={`${inputClass} appearance-none cursor-pointer`}
                    >
                      <option value="" disabled>Pilih Universitas</option>
                      {PARTNER_UNIVERSITIES.map(univ => (
                        <option key={univ} value={univ} className="text-ink">{univ}</option>
                      ))}
                    </select>
                    <div className="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-ink/40 group-focus-within:text-terra transition-colors px-1 bg-cream">
                      <ChevronDown size={18} />
                    </div>
                  </div>
                  {errors.asal_universitas && <p className={errorClass}>{errors.asal_universitas}</p>}
                </div>
              </div>

              {/* Jurusan & WhatsApp */}
              <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div className="flex flex-col gap-2">
                  <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">
                    Program Studi / Jurusan <span className="text-terra">*</span>
                  </label>
                  <input
                    type="text"
                    value={data.program_studi}
                    onChange={e => setData('program_studi', e.target.value)}
                    placeholder="Contoh: Sistem Informasi"
                    required
                    className={inputClass}
                  />
                  {errors.program_studi && <p className={errorClass}>{errors.program_studi}</p>}
                </div>
                <div className="flex flex-col gap-2">
                  <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">
                    Nomor WhatsApp <span className="text-terra">*</span>
                  </label>
                  <input
                    type="text"
                    value={data.no_whatsapp}
                    onChange={e => setData('no_whatsapp', e.target.value)}
                    placeholder="Contoh: 081234567890"
                    required
                    className={inputClass}
                  />
                  {errors.no_whatsapp && <p className={errorClass}>{errors.no_whatsapp}</p>}
                </div>
              </div>

              {/* Email */}
              <div className="flex flex-col gap-2">
                <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">
                  Alamat Email Aktif <span className="text-terra">*</span>
                </label>
                <input
                  type="email"
                  value={data.email}
                  onChange={e => setData('email', e.target.value)}
                  placeholder="Contoh: budi@gmail.com"
                  required
                  className={inputClass}
                />
                {errors.email && <p className={errorClass}>{errors.email}</p>}
              </div>

              {/* Tanggal Rencana Magang */}
              <div className="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 bg-sage/10 border-[2.5px] border-ink mt-2">
                <div className="flex flex-col gap-2">
                  <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">
                    Rencana Mulai Magang <span className="text-terra">*</span>
                  </label>
                  <input
                    type="date"
                    value={data.tanggal_mulai}
                    onChange={e => setData('tanggal_mulai', e.target.value)}
                    required
                    className="w-full bg-white border-[2.5px] border-ink p-4 font-mono text-sm focus:outline-none focus:shadow-[3px_3px_0_#2C1F14] transition-all"
                  />
                  {errors.tanggal_mulai && <p className={errorClass}>{errors.tanggal_mulai}</p>}
                </div>
                <div className="flex flex-col gap-2">
                  <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">
                    Rencana Selesai Magang <span className="text-terra">*</span>
                  </label>
                  <input
                    type="date"
                    value={data.tanggal_selesai}
                    onChange={e => setData('tanggal_selesai', e.target.value)}
                    required
                    className="w-full bg-white border-[2.5px] border-ink p-4 font-mono text-sm focus:outline-none focus:shadow-[3px_3px_0_#2C1F14] transition-all"
                  />
                  {errors.tanggal_selesai && <p className={errorClass}>{errors.tanggal_selesai}</p>}
                </div>
              </div>

              {/* Lampiran Link CV / Proposal */}
              <div className="flex flex-col gap-8 mt-4 pt-8 border-t-[3px] border-ink border-dashed">
                <div className="flex items-center gap-3 text-terra mb-2">
                  <BookOpen size={24} />
                  <h3 className="font-instrument italic font-bold text-2xl text-ink">Dokumen Lampiran</h3>
                </div>

                <div className="flex flex-col gap-2">
                  <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">
                    Link Tautan CV (Curriculum Vitae) <span className="text-terra">*</span>
                  </label>
                  <div className="relative">
                    <input
                      type="url"
                      value={data.link_cv}
                      onChange={e => setData('link_cv', e.target.value)}
                      placeholder="https://drive.google.com/..."
                      required
                      className={`${inputClass} pl-12`}
                    />
                    <LinkIcon size={18} className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/50" />
                  </div>
                  {errors.link_cv && <p className={errorClass}>{errors.link_cv}</p>}
                  <p className="text-[9px] font-mono font-bold text-steel italic">Pastikan link Google Drive atau portofolio Anda dapat diakses secara publik.</p>
                </div>

                <div className="flex flex-col gap-2">
                  <label className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/70">
                    Link Tautan Proposal Magang <span className="text-terra">*</span>
                  </label>
                  <div className="relative">
                    <input
                      type="url"
                      value={data.link_proposal}
                      onChange={e => setData('link_proposal', e.target.value)}
                      placeholder="https://drive.google.com/..."
                      required
                      className={`${inputClass} pl-12`}
                    />
                    <LinkIcon size={18} className="absolute left-4 top-1/2 -translate-y-1/2 text-ink/50" />
                  </div>
                  {errors.link_proposal && <p className={errorClass}>{errors.link_proposal}</p>}
                  <p className="text-[9px] font-mono font-bold text-steel italic">Pastikan proposal resmi dari kampus (berupa link dapat diakses).</p>
                </div>
              </div>

              {/* Submit */}
              <div className="mt-8">
                <button
                  type="submit"
                  disabled={processing}
                  className="w-full btn-primary py-5 text-sm disabled:opacity-60 disabled:cursor-not-allowed"
                >
                  {processing ? 'Mengirim...' : 'Kirim Permohonan Magang'}
                </button>
              </div>

            </div>
          </form>
        </motion.div>
      </main>
    </div>
  );
}
