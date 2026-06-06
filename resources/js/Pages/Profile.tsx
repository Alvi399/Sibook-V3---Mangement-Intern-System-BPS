import React from 'react';
import { Head, useForm, usePage } from '@inertiajs/react';
import { motion } from 'motion/react';
import { CheckCircle, AlertCircle, ChevronDown } from 'lucide-react';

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

export default function Profile() {
  const { user, flash, errors: pageErrors } = usePage<any>().props;

  const { data, setData, post, processing, errors } = useForm({
    name:              user?.name ?? '',
    email:             user?.email ?? '',
    no_whatsapp:       user?.no_whatsapp ?? '',
    tanggal_lahir:     user?.tanggal_lahir ?? '',
    asal_universitas:  user?.asal_universitas ?? '',
    tim_divisi:        user?.tim_divisi ?? '',
    jenis_kelamin:     user?.jenis_kelamin ?? 'Laki-laki',
    tanggal_masuk:     user?.tanggal_masuk ?? '',
    tanggal_keluar:    user?.tanggal_keluar ?? '',
  });

  const submit = (e: React.FormEvent) => {
    e.preventDefault();
    post(route('profile.update'));
  };

  const inputClass = "w-full bg-cream border-[2.5px] border-ink p-3 font-mono text-sm focus:outline-none focus:bg-white focus:shadow-[3px_3px_0_#2C1F14] transition-all";

  return (
    <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} className="flex flex-col gap-10 max-w-5xl mx-auto">
      <Head title="Profil Saya" />

      <header className="border-b-[3px] border-ink pb-6">
        <h1 className="text-3xl md:text-5xl font-instrument italic font-bold">Profil Saya</h1>
        <p className="font-mono text-[10px] tracking-[0.3em] font-bold text-steel mt-3 uppercase">PENGATURAN AKUN & PERSONALIA</p>
      </header>

      {/* Flash messages */}
      {flash?.success && (
        <div className="flex items-center gap-3 bg-sage/10 border-2 border-sage text-ink px-5 py-4">
          <CheckCircle size={18} className="text-sage shrink-0" />
          <span className="font-mono text-[11px] font-bold">{flash.success}</span>
        </div>
      )}
      {flash?.error && (
        <div className="flex items-center gap-3 bg-terra/10 border-2 border-terra text-terra px-5 py-4">
          <AlertCircle size={18} className="shrink-0" />
          <span className="font-mono text-[11px] font-bold">{flash.error}</span>
        </div>
      )}
      {pageErrors?.error && (
        <div className="flex items-center gap-3 bg-terra/10 border-2 border-terra text-terra px-5 py-4">
          <AlertCircle size={18} className="shrink-0" />
          <span className="font-mono text-[11px] font-bold">{pageErrors.error}</span>
        </div>
      )}

      <div className="bg-card border-[3px] border-ink shadow-hard rounded-sm p-6 md:p-10 mb-10">
        <form className="flex flex-col gap-6" onSubmit={submit}>
          
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Nama Lengkap</label>
              <input type="text" value={data.name} onChange={e => setData('name', e.target.value)} className={inputClass} required />
              {errors.name && <span className="text-terra text-[10px] font-bold">{errors.name}</span>}
            </div>
            <div className="flex flex-col gap-2">
              <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Username</label>
              <input type="text" value={user?.username ?? ''} disabled className="w-full bg-ink/5 border-[2.5px] border-ink/30 p-3 font-mono text-sm text-ink/60 cursor-not-allowed" />
              <span className="text-[9px] font-mono font-bold text-steel italic">Username tidak dapat diubah.</span>
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Email</label>
              <input type="email" value={data.email} onChange={e => setData('email', e.target.value)} className={inputClass} required />
              {errors.email && <span className="text-terra text-[10px] font-bold">{errors.email}</span>}
            </div>
            <div className="flex flex-col gap-2">
              <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Nomor Whatsapp</label>
              <input type="text" value={data.no_whatsapp} onChange={e => setData('no_whatsapp', e.target.value)} className={inputClass} required />
              {errors.no_whatsapp && <span className="text-terra text-[10px] font-bold">{errors.no_whatsapp}</span>}
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Tanggal Lahir</label>
              <input type="date" value={data.tanggal_lahir} onChange={e => setData('tanggal_lahir', e.target.value)} className={inputClass} />
              {errors.tanggal_lahir && <span className="text-terra text-[10px] font-bold">{errors.tanggal_lahir}</span>}
            </div>
            <div className="flex flex-col gap-2 relative group">
              <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Asal Universitas</label>
              <select 
                value={data.asal_universitas} 
                onChange={e => setData('asal_universitas', e.target.value)} 
                className={`${inputClass} appearance-none cursor-pointer pr-10`}
              >
                <option value="" disabled>Pilih Universitas</option>
                {PARTNER_UNIVERSITIES.map(univ => (
                  <option key={univ} value={univ}>{univ}</option>
                ))}
              </select>
              <div className="absolute right-4 top-[35px] pointer-events-none text-ink/40">
                <ChevronDown size={18} />
              </div>
            </div>
          </div>

          <div className="flex flex-col gap-2">
            <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Team / Divisi</label>
            <select value={data.tim_divisi} onChange={e => setData('tim_divisi', e.target.value)} className={inputClass + " appearance-none cursor-pointer"}>
              <option value="">-- Pilih Team / Divisi --</option>
              {[
                'Distribusi', 'ZI', 'PSS', 'POTIK', 'Produksi', 'Sosial', 
                'TU', 'Neraca', 'Humas', 'IPDS', 'Umum', 'UKK'
              ].map(team => (
                <option key={team} value={team}>{team}</option>
              ))}
            </select>
          </div>

          <div className="flex flex-col gap-3 mt-2">
            <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Jenis Kelamin</label>
            <div className="flex items-center gap-8">
              {['Laki-laki', 'Perempuan'].map(j => (
                <label key={j} className="flex items-center gap-3 cursor-pointer font-bold text-sm text-ink/80 hover:text-ink transition-colors">
                  <input type="radio" name="gender" value={j} checked={data.jenis_kelamin === j} onChange={() => setData('jenis_kelamin', j)} className="w-4 h-4 accent-terra border-2 border-ink" />
                  {j}
                </label>
              ))}
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-2">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Tanggal Masuk</label>
              <input type="date" value={data.tanggal_masuk} onChange={e => setData('tanggal_masuk', e.target.value)} className={inputClass} />
              {errors.tanggal_masuk && <span className="text-terra text-[10px] font-bold">{errors.tanggal_masuk}</span>}
            </div>
            <div className="flex flex-col gap-2">
              <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Tanggal Keluar</label>
              <input type="date" value={data.tanggal_keluar} onChange={e => setData('tanggal_keluar', e.target.value)} className={inputClass} />
              {errors.tanggal_keluar && <span className="text-terra text-[10px] font-bold">{errors.tanggal_keluar}</span>}
            </div>
            <div className="flex flex-col gap-2">
              <label className="text-[10px] font-bold uppercase tracking-widest text-ink/70">Total Hari Kerja Aktif</label>
              <input type="text" value={(user?.total_hari_kerja ?? 0) + ' Hari'} disabled className="w-full bg-ink/5 border-[2.5px] border-ink/30 p-3 font-mono text-sm text-ink/60 cursor-not-allowed" />
            </div>
          </div>

          <div className="pt-8 border-t-[3px] border-ink mt-4 flex justify-end">
            <button type="submit" disabled={processing}
              className="btn-primary px-10 py-3 w-full sm:w-auto text-sm disabled:opacity-60 flex items-center justify-center gap-2">
              {processing ? <><span className="animate-spin border-2 border-white border-t-transparent rounded-full w-4 h-4"></span> Menyimpan...</> : 'Simpan Perubahan'}
            </button>
          </div>
        </form>
      </div>
    </motion.div>
  );
}
