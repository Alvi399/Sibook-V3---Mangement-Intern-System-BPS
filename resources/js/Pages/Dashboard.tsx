import { usePage, Link } from '@inertiajs/react';
import { motion } from 'motion/react';
import { 
  ArrowRight, 
  ArrowUpRight, 
  Mail, 
  Phone, 
  Calendar as CalendarIcon,
  LogIn,
  LogOut,
  Lock,
  BookText,
  Clock,
  FileSignature
} from 'lucide-react';

export default function Dashboard() {
  const { auth, pengumumans, logbooks, logbookCount, logbookSelesai, gsbpmStats, presensiToday, presensiAllCount, flash, errors: pageErrors, izinTotal } = usePage<any>().props;
  const user = auth.user;

  const recentLogs = logbooks ? logbooks.slice(0, 3).map((log: any) => {
    const d = new Date(log.tanggal_pengerjaan);
    return { 
      date: d.getDate().toString(), 
      month: d.toLocaleString('id-ID', { month: 'short' }).toUpperCase(), 
      title: log.jenis_kegiatan, 
      color: log.is_selesai ? 'sage' : 'terra', 
      desc: log.deskripsi_kegiatan 
    };
  }) : [];

  const initialName = user?.name ? user.name.split(' ').map((n: string) => n[0]).join('').substring(0, 2).toUpperCase() : 'ME';
  const attendanceRate = user.total_hari_kerja > 0 ? ((presensiAllCount / user.total_hari_kerja) * 100).toFixed(1) : '100.0';

  return (
    <motion.div 
      initial={{ opacity: 0, y: 10 }}
      animate={{ opacity: 1, y: 0 }}
      className="flex flex-col gap-8 md:gap-12"
    >
      {flash?.success && (
        <div className="bg-sage/10 border-2 border-sage text-sage px-6 py-4 rounded text-sm font-bold tracking-widest font-mono">
          {flash.success}
        </div>
      )}
      {flash?.error && (
        <div className="bg-terra/10 border-2 border-terra text-terra px-6 py-4 rounded text-sm font-bold tracking-widest font-mono shadow-hard-sm">
          {flash.error}
        </div>
      )}
      {pageErrors?.error && (
        <div className="bg-terra/10 border-2 border-terra text-terra px-6 py-4 rounded text-sm font-bold tracking-widest font-mono shadow-hard-sm">
          {pageErrors.error}
        </div>
      )}

      {/* Welcome Section */}
      <div className="grid grid-cols-1 xl:grid-cols-2 gap-12 items-start">
        <div className="pt-4">
          <h2 className="text-[10px] tracking-[0.3em] text-steel font-bold uppercase font-mono mb-4">Dashboard Overview</h2>
          <h3 className="font-instrument text-4xl md:text-6xl text-ink leading-[1.1] mb-4">
            Welcome Back,<br/>
            <em className="text-terra">{user.name}</em>
          </h3>
          <p className="font-mono text-sm text-ink/70 mt-6 max-w-md border-l-2 border-terra pl-4 leading-relaxed font-bold">
            Data dashboard Anda telah ter-update. Tetap semangat menjalani hari ini!
          </p>
        </div>

        {/* Profile Card */}
        <div className="bg-card border-[3px] border-ink rounded-sm shadow-hard flex flex-col group transition-transform hover:-translate-y-1">
          <div className="p-6 md:p-8 flex flex-col sm:flex-row items-center sm:items-start gap-6 md:gap-8 border-b-[3px] border-ink text-center sm:text-left">
            <div className="w-16 h-16 bg-steel border-[3px] border-ink rounded shadow-hard-sm flex items-center justify-center font-display text-4xl text-cream shrink-0">
              {initialName}
            </div>
            <div>
              <h4 className="font-instrument text-2xl md:text-3xl text-ink leading-none mb-3">{user.name}</h4>
              <span className="inline-block bg-terra text-cream text-[9px] font-bold tracking-widest uppercase px-3 py-1 border-2 border-ink">
                Peserta Magang
              </span>
            </div>
          </div>
          <div className="p-8 bg-[#FDF8F0] grid grid-cols-1 sm:grid-cols-2 gap-6 text-[11px] font-mono font-bold text-ink">
            <div className="flex items-center gap-3">
              <span className="w-7 h-7 bg-sage border-2 border-ink rounded flex items-center justify-center text-ink shrink-0">
                <Mail size={14} />
              </span>
              <span className="truncate" title={user.email}>{user.email}</span>
            </div>
            <div className="flex items-center gap-3">
              <span className="w-7 h-7 bg-sage border-2 border-ink rounded flex items-center justify-center text-ink shrink-0">
                <Phone size={14} />
              </span>
              {user.no_whatsapp}
            </div>
            <div className="flex items-center gap-3 sm:col-span-2">
              <span className="w-7 h-7 bg-sage border-2 border-ink rounded flex items-center justify-center text-ink shrink-0">
                <CalendarIcon size={14} />
              </span>
              {user.tanggal_masuk ? new Date(user.tanggal_masuk).toLocaleDateString('id-ID', { month: 'short', year: 'numeric'}) : '-'} 
              {' — '} 
              {user.tanggal_keluar ? new Date(user.tanggal_keluar).toLocaleDateString('id-ID', { month: 'short', year: 'numeric'}) : '-'}
            </div>
          </div>
        </div>
      </div>

      {/* Quick Indicators Section */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        {/* Presensi Card */}
        <div className="bg-card border-[3px] border-ink rounded shadow-hard flex flex-col items-center justify-center p-6 hover:-translate-y-1 hover:shadow-[6px_6px_0_#2C1F14] transition-all">
          <div className="w-12 h-12 rounded-full bg-[#8B9BED]/10 border-2 border-ink flex items-center justify-center mb-3 shadow-[2px_2px_0_#2C1F14]">
            <Clock size={20} className="text-[#8B9BED]" />
          </div>
          <span className="font-mono text-[10px] font-bold text-ink/60 uppercase tracking-widest mb-1">Presensi</span>
          <span className="font-display text-4xl text-ink leading-none">{presensiAllCount?.toString() || '0'}</span>
        </div>

        {/* Logbook Card */}
        <div className="bg-card border-[3px] border-ink rounded shadow-hard flex flex-col items-center justify-center p-6 hover:-translate-y-1 hover:shadow-[6px_6px_0_#2C1F14] transition-all">
          <div className="w-12 h-12 rounded-full bg-[#64C9A2]/10 border-2 border-ink flex items-center justify-center mb-3 shadow-[2px_2px_0_#2C1F14]">
            <BookText size={20} className="text-[#64C9A2]" />
          </div>
          <span className="font-mono text-[10px] font-bold text-ink/60 uppercase tracking-widest mb-1">Logbook</span>
          <span className="font-display text-4xl text-ink leading-none">{logbookCount?.toString() || '0'}</span>
        </div>

        {/* Izin Card */}
        <div className="bg-card border-[3px] border-ink rounded shadow-hard flex flex-col items-center justify-center p-6 hover:-translate-y-1 hover:shadow-[6px_6px_0_#2C1F14] transition-all">
          <div className="w-12 h-12 rounded-full bg-[#C68AED]/10 border-2 border-ink flex items-center justify-center mb-3 shadow-[2px_2px_0_#2C1F14]">
            <FileSignature size={20} className="text-[#C68AED]" />
          </div>
          <span className="font-mono text-[10px] font-bold text-ink/60 uppercase tracking-widest mb-1">Total Izin</span>
          <span className="font-display text-4xl text-ink leading-none">{izinTotal ?? 0}</span>
        </div>
      </div>

      {/* Stats and Presence Section */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
        {/* Attendance Card */}
        <div className="lg:col-span-4 bg-ink border-[3px] border-ink rounded shadow-hard flex flex-col justify-between p-8 min-h-[300px]">
          <div className="text-[10px] tracking-widest uppercase font-mono font-bold text-cream/70 mb-8 flex items-center gap-3">
            <span className="w-3 h-3 bg-terra border border-ink" />
            Attendance Rate
          </div>
          <div className="flex items-end justify-between border-b-2 border-[#4A3D32] pb-6 mb-6">
            <div className="font-display text-6xl md:text-8xl text-terra leading-none tracking-wide">{attendanceRate}</div>
            <div className="font-mono text-sm text-cream/60 font-bold mb-2">%</div>
          </div>
          <div className="w-full h-4 bg-[#3D2E22] border-2 border-ink rounded-full overflow-hidden">
            <motion.div 
              initial={{ width: 0 }}
              animate={{ width: `${attendanceRate}%` }}
              transition={{ duration: 1, ease: 'easeOut' }}
              className="h-full bg-terra border-r-2 border-ink" 
            />
          </div>
        </div>

        {/* Presensi Section */}
        <div className="lg:col-span-8 flex flex-col gap-6">
          <div className="flex items-center gap-3 text-[10px] tracking-widest text-ink font-bold uppercase font-mono">
            <span className="w-3 h-3 bg-terra border-2 border-ink" />
            Status Presensi Hari Ini
          </div>
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-8 h-full">
            {/* Datang */}
            <Link href={route('presensi.index')} className="group bg-steel border-[3px] border-ink rounded shadow-hard hover:shadow-[6px_6px_0_#2C1F14] transition-all hover:-translate-y-1 hover:-translate-x-1 active:translate-y-1 active:translate-x-1 active:shadow-none flex flex-col text-left overflow-hidden h-full">
              <div className="w-full px-5 py-4 bg-black/10 border-b-[3px] border-ink flex justify-between items-center text-cream">
                <span className="font-mono text-[10px] font-bold tracking-widest uppercase">Pencatatan Masuk</span>
                <LogIn size={16} />
              </div>
              <div className="p-8 flex flex-col flex-1 justify-between gap-8 h-full">
                <div className="font-display text-4xl sm:text-5xl md:text-6xl text-cream tracking-widest">
                  {presensiToday?.jam_datang ? presensiToday.jam_datang.substring(11, 16) : 'DATANG'}
                </div>
                <div className="flex items-center justify-between px-4 py-3 bg-black/10 border-2 border-cream/20 rounded text-[10px] font-mono font-bold tracking-widest uppercase text-cream group-hover:bg-terra group-hover:border-ink transition-colors">
                  <span>{presensiToday?.jam_datang ? 'Tercatat' : 'Tekan untuk merekam'}</span>
                  <ArrowRight size={14} />
                </div>
              </div>
            </Link>
            {/* Pulang */}
            <Link href={route('presensi.index')} className="group bg-terra border-[3px] border-ink rounded shadow-hard hover:shadow-[6px_6px_0_#2C1F14] transition-all hover:-translate-y-1 hover:-translate-x-1 active:translate-y-1 active:translate-x-1 active:shadow-none flex flex-col text-left overflow-hidden h-full">
              <div className="w-full px-5 py-4 bg-black/10 border-b-[3px] border-ink flex justify-between items-center text-cream">
                <span className="font-mono text-[10px] font-bold tracking-widest uppercase">Pencatatan Keluar</span>
                <LogOut size={16} />
              </div>
              <div className="p-8 flex flex-col flex-1 justify-between gap-8 h-full">
                <div className="font-display text-4xl sm:text-5xl md:text-6xl text-cream tracking-widest">
                  {presensiToday?.jam_pulang ? presensiToday.jam_pulang.substring(11, 16) : 'PULANG'}
                </div>
                <div className="flex items-center justify-between px-4 py-3 bg-black/10 border-2 border-cream/20 rounded text-[10px] font-mono font-bold tracking-widest uppercase text-cream/80 group-hover:bg-terra group-hover:border-ink">
                  <span>{presensiToday?.jam_pulang ? 'Tercatat' : 'Belum tercatat'}</span>
                  <ArrowRight size={14} />
                </div>
              </div>
            </Link>
          </div>
        </div>
      </div>

      {/* GSBPM Progress — BUG4 FIX */}
      <div className="bg-card border-[3px] border-ink rounded shadow-hard overflow-hidden">
        <div className="flex justify-between items-center px-8 py-5 bg-ink border-b-[3px] border-ink">
          <h3 className="font-mono text-[11px] font-bold tracking-widest uppercase text-cream flex items-center gap-3">
            <BookText size={18} className="text-terra" />
            GSBPM Terpenuhi
          </h3>
          <Link href={route('logbook.index')} className="font-mono text-[10px] font-bold tracking-widest uppercase text-terra hover:text-cream transition-colors flex items-center gap-2">
            Buka Logbook <ArrowRight size={14} />
          </Link>
        </div>
        <div className="p-6 md:p-8 flex flex-col gap-4">
          <div className="flex flex-wrap gap-3">
            {(gsbpmStats || []).map((g: any, i: number) => {
              if (g.total === 0) return null;
              return (
                <div key={i} className="flex items-center bg-cream border-[2px] border-ink shadow-hard-sm hover:-translate-y-0.5 hover:shadow-hard transition-all cursor-default">
                  <span className="px-3 py-2 font-mono text-[10px] sm:text-xs font-bold uppercase tracking-widest text-ink border-r-[2px] border-ink">
                    {g.phase}
                  </span>
                  <span className="px-4 py-2 font-display text-lg sm:text-xl text-cream bg-terra">
                    {g.total}
                  </span>
                </div>
              );
            })}
          </div>
          {(!gsbpmStats || gsbpmStats.length === 0 || gsbpmStats.every((g: any) => g.total === 0)) && (
             <div className="text-center py-6 bg-ink/5 border-2 border-dashed border-ink/20">
               <p className="font-mono text-xs font-bold text-ink/50 uppercase tracking-widest">Belum ada tugas tercatat</p>
             </div>
          )}
        </div>
        <div className="px-8 py-4 border-t-2 border-ink/10 flex items-center justify-between">
          <span className="font-mono text-[10px] font-bold uppercase tracking-widest text-ink/50">Total Selesai</span>
          <span className="font-mono text-sm font-bold text-ink">{logbookSelesai ?? 0} / {logbookCount ?? 0} Logbook</span>
        </div>
      </div>
    </motion.div>
  );
}
