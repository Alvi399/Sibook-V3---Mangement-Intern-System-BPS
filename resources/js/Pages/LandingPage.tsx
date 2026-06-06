import React, { useState, useRef } from 'react';
import { motion } from 'motion/react';
import { BookOpen, ArrowRight, ArrowUpRight, Instagram, MessageCircle, Mail, Star, Users, Briefcase, Award, Quote } from 'lucide-react';
import { Link, usePage } from '@inertiajs/react';

const PartnerLogo = ({ name, domain, customLogo }: { name: string, domain: string, customLogo?: string }) => {
  const [imgIndex, setImgIndex] = useState(0);
  const fallbacks = [
    ...(customLogo ? [customLogo] : []),
    `https://logo.clearbit.com/${domain}`,
    `https://s2.googleusercontent.com/s2/favicons?domain=${domain}&sz=128`,
    `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=random`
  ];

  return (
    <img 
      src={fallbacks[imgIndex]} 
      alt={name} 
      className="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all"
      onError={() => {
        if (imgIndex < fallbacks.length - 1) {
          setImgIndex(imgIndex + 1);
        }
      }}
    />
  );
};

const STATIC_TESTIMONIALS = [
  { name: 'Ahmad Faisal', univ: 'Universitas Brawijaya', text: 'Pengalaman magang di BPS Surabaya sangat menantang! Data yang kami olah benar-benar digunakan untuk kebijakan publik yang krusial.', rating: 5 },
  { name: 'Diana Puspita', univ: 'Institut Teknologi Sepuluh Nopember', text: 'Sistem dan birokrasinya sangat terstruktur rapi. Pembimbingnya sangat suportif dan banyak insight ilmu statistik terapan yang saya dapatkan.', rating: 5 },
  { name: 'Kevin Santoso', univ: 'Universitas Airlangga', text: 'Mengenal langsung proses GSBPM dari perancangan hingga diseminasi memberi saya gambaran nyata tentang core system dunia kerja data analyst.', rating: 5 },
  { name: 'Nadia Salsabila', univ: 'Universitas Negeri Surabaya', text: 'Budaya kerja di sini sangat disiplin namun tetap asik. Banyak ilmu baru yang tidak saya dapatkan di bangku perkuliahan.', rating: 4 },
  { name: 'Bima Satya', univ: 'Politeknik Statistika STIS', text: 'Instruktur BPS tidak pelit ilmu. Kesempatan ikut survei lapangan membuka mata saya betapa pentingnya presisi kualitas data primer.', rating: 5 },
];

export default function LandingPage() {
  const { totalMahasiswa, totalLogbook, attendanceRate, testimonials: dbTestimonials, overallRating } = usePage<any>().props;
  // Merge DB testimonials with static fallback, then duplicate for marquee
  const displayTestimonials = [...(dbTestimonials && dbTestimonials.length > 0 ? dbTestimonials : STATIC_TESTIMONIALS), ...(dbTestimonials && dbTestimonials.length > 0 ? dbTestimonials : STATIC_TESTIMONIALS)];

  const [currentArchiveSlide, setCurrentArchiveSlide] = useState(0);
  const archiveRef = useRef<HTMLDivElement>(null);
  const archiveSlides = [
    '/src_img/archive/slide1.jpeg',
    '/src_img/archive/slide2.jpeg',
    '/src_img/archive/slide3.jpg'
  ];

  const partners = [
    { name: "Universitas Brawijaya", domain: "ub.ac.id" },
    { name: "Institut Teknologi Sepuluh Nopember", domain: "its.ac.id" },
    { name: "Universitas Airlangga", domain: "unair.ac.id" },
    { name: "Universitas Negeri Surabaya", domain: "unesa.ac.id", customLogo: "/src_img/unesa.jpg" },
    { name: "Universitas 17 Agustus 1945", domain: "untag-sby.ac.id", customLogo: "/src_img/untag.jpg" },
    { name: "Politeknik Statistika STIS", domain: "stis.ac.id", customLogo: "https://upload.wikimedia.org/wikipedia/commons/d/d0/Lambang_Politeknik_Statistika_STIS.png" },
    { name: "Politeknik Negeri Jember", domain: "polije.ac.id", customLogo: "/src_img/Politeknik%20Negeri%20Jember.png" },
    { name: "UPN \"Veteran\" Jawa Timur", domain: "upnjatim.ac.id", customLogo: "/src_img/upn%20veteran.png" },
    { name: "Universitas Telkom", domain: "telkomuniversity.ac.id" },
    { name: "UIN Sunan Ampel Surabaya", domain: "uinsa.ac.id", customLogo: "/src_img/uinsa.jpg" },
    { name: "Universitas Bhayangkara Surabaya", domain: "ubhara.ac.id", customLogo: "https://upload.wikimedia.org/wikipedia/id/0/0a/Logo_Universitas_Bhayangkara_Surabaya.png" }
  ];

  return (
    <div className="bg-cream min-h-screen text-ink font-mono selection:bg-terra selection:text-cream">
      {/* Top Navbar */}
      <nav className="sticky top-0 z-50 flex justify-between items-center w-full px-10 py-6 bg-cream border-b-[2.5px] border-ink">
        <Link href="/" className="flex items-center">
          <img src="/sibook-logo.svg" alt="Sibook Logo" className="h-10 w-auto" />
        </Link>
        <Link href="/permohonan-magang">
          <button className="btn-primary">Permohonan Magang</button>
        </Link>
      </nav>

      <main>
        {/* Hero Section */}
        <section className="max-w-screen-2xl mx-auto px-10 py-24 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
          <motion.div 
            initial={{ opacity: 0, x: -20 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.6 }}
            className="flex flex-col gap-8"
          >
            <div>
              <span className="bg-sage px-3 py-1 border-[2.5px] border-ink text-xs font-bold uppercase tracking-widest inline-block mb-6">
                The Archive
              </span>
              <h1 className="font-instrument text-7xl md:text-9xl leading-none font-bold mb-6">
                MAGISTRA BPS <br />
                <span className="italic text-terra">Kota Surabaya</span>
              </h1>
              <p className="text-lg md:text-xl text-ink/80 max-w-md border-l-[2.5px] border-terra pl-4 leading-relaxed font-medium">
                Wujudkan Karir Impianmu Bersama Kami. A highly curated, rigorous program for the next generation of data stewards and analysts.
              </p>
            </div>
            <div className="flex gap-4">
              <Link href="/login">
                <button className="btn-primary px-8 py-3">Masuk</button>
              </Link>
              <Link href="/register">
                <button className="btn-secondary px-8 py-3 flex items-center gap-2">
                  <BookOpen size={18} />
                  Register
                </button>
              </Link>
            </div>
          </motion.div>

          <motion.div 
            initial={{ opacity: 0, scale: 0.95 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 0.8, delay: 0.2 }}
            className="relative"
          >
            <div className="border-[2.5px] border-ink p-2 shadow-hard bg-white rotate-1 hover:rotate-0 transition-transform duration-500">
              <div 
                ref={archiveRef}
                className="border-[2.5px] border-ink overflow-hidden h-[600px] relative bg-ink"
              >
                {archiveSlides.map((slide, i) => {
                  const offset = (i - currentArchiveSlide + archiveSlides.length) % archiveSlides.length;
                  const isCurrent = offset === 0;
                  const isPrev = offset === archiveSlides.length - 1;

                  return (
                    <motion.div
                      key={slide}
                      className="absolute inset-0 origin-bottom flex items-center justify-center overflow-hidden"
                      initial={false}
                      animate={{
                        zIndex: isCurrent ? 10 : isPrev ? 20 : 0,
                        x: isPrev ? '100%' : 0,
                        rotate: isPrev ? 10 : 0,
                        scale: isCurrent ? 1 : isPrev ? 1 : 0.85,
                        opacity: isPrev ? 0 : 1,
                      }}
                      transition={{ duration: 0.6, ease: [0.22, 1, 0.36, 1] }}
                    >
                      <motion.img 
                        src={slide} 
                        alt={`Archive Slide ${i + 1}`} 
                        drag={isCurrent}
                        dragConstraints={archiveRef}
                        dragElastic={0.1}
                        whileDrag={{ cursor: "grabbing" }}
                        onClick={() => {
                          if (isCurrent) setCurrentArchiveSlide(prev => (prev + 1) % archiveSlides.length);
                        }}
                        className={`h-[110%] w-auto max-w-none max-h-none filter contrast-125 sepia-[.15] ${isCurrent ? 'cursor-grab active:cursor-grabbing' : ''}`}
                        referrerPolicy="no-referrer"
                        draggable={false}
                      />
                    </motion.div>
                  );
                })}
                <div className="absolute bottom-6 right-6 bg-cream border-[2.5px] border-ink px-4 py-2 text-xs font-bold uppercase tracking-widest shadow-hard z-50 pointer-events-none">
                  ARCHIVE 2026
                </div>
              </div>
            </div>
          </motion.div>
        </section>

        {/* Stats Section */}
        <section className="bg-ink py-20 border-y-[2.5px] border-ink relative overflow-hidden">
          <div className="absolute right-0 top-1/2 -translate-y-1/2 opacity-5 pointer-events-none text-[300px] font-display leading-none text-cream select-none">
            ARCHIVE
          </div>
          <div className="max-w-screen-2xl mx-auto px-10 relative z-10 grid grid-cols-1 md:grid-cols-3 gap-12">
            {[
              { val: attendanceRate != null ? `${attendanceRate}%` : '—', label: 'Attendance Rate', color: 'terra' },
              { val: totalMahasiswa != null ? `${totalMahasiswa}+` : '—', label: 'Mahasiswa Magang', color: 'steel' },
              { val: totalLogbook != null ? totalLogbook.toLocaleString('id-ID') : '—', label: 'Rekaman Aktivitas', color: 'sage' }
            ].map((stat, i) => (
              <motion.div 
                key={i}
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                transition={{ delay: i * 0.1 }}
                viewport={{ once: true }}
                className={`border-l-[3px] border-${stat.color} pl-8 py-4`}
              >
                <div className="font-display text-8xl text-cream leading-none mb-3">{stat.val}</div>
                <div className={`text-${stat.color} text-sm font-bold uppercase tracking-[0.2em]`}>{stat.label}</div>
              </motion.div>
            ))}
          </div>
        </section>

        {/* Protocols Section */}
        <section className="max-w-screen-2xl mx-auto px-10 py-32">
          <div className="flex justify-between items-end mb-16 border-b-[2.5px] border-ink pb-8">
            <div>
              <h2 className="font-instrument text-6xl font-bold italic">GSBPM</h2>
              <p className="text-ink/60 mt-3 uppercase tracking-widest text-xs font-bold">Generic Statistical Business Process Model</p>
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            {[
              { title: 'Specify Needs', protocol: 'Phase 1', duration: 'STG 1', color: 'steel', desc: 'Identifikasi kebutuhan data berdasarkan perumusan masalah, konsultasi pihak terkait, serta penetapan output dan indikator statistik.' },
              { title: 'Design', protocol: 'Phase 2', duration: 'STG 2', color: 'terra', desc: 'Perancangan output, deskripsi variabel, metode pengumpulan data, kerangka sampel, hingga alur kerja sistem dari awal sampai diseminasi.' },
              { title: 'Build', protocol: 'Phase 3', duration: 'STG 3', color: 'sage', desc: 'Pembangunan instrumen pengumpulan data (kuesioner), pengujian sistem, dan memastikan seluruh alur kerja proses bisnis berjalan dengan baik.' },
              { title: 'Collect', protocol: 'Phase 4', duration: 'STG 4', color: 'steel', desc: 'Pelaksanaan pengumpulan data di lapangan, mulai dari membangun kerangka sampel hingga persiapan petugas yang mumpuni sesuai SOP.' },
              { title: 'Process', protocol: 'Phase 5', duration: 'STG 5', color: 'terra', desc: 'Integrasi data hasil pengumpulan, penyuntingan (editing), penyahihan (validation), imputasi, serta penghitungan bobot (weight).' },
              { title: 'Analyse', protocol: 'Phase 6', duration: 'STG 6', color: 'sage', desc: 'Transformasi data menjadi naskah output (tabulasi), pemeriksaan konsistensi antartabel, dan interpretasi hasil melalui analisis statistik.' },
              { title: 'Disseminate', protocol: 'Phase 7', duration: 'STG 7', color: 'steel', desc: 'Penyiapan produk diseminasi, sinkronisasi metadata, manajemen rilis, hingga promosi produk statistik kepada pengguna data.' },
              { title: 'Evaluate', protocol: 'Phase 8', duration: 'STG 8', color: 'terra', desc: 'Pengumpulan masukan evaluasi dari tiap tahapan proses bisnis dan penyusunan laporan evaluasi untuk rekomendasi perbaikan.' }
            ].map((card, i) => (
              <motion.div 
                key={i}
                whileHover={{ y: -8 }}
                className={`bg-${card.color} border-[2.5px] border-ink shadow-hard p-6 flex flex-col h-[380px] text-cream transition-transform`}
              >
                <div className="flex justify-between items-start mb-6">
                  <span className="bg-cream text-ink text-[10px] font-bold uppercase tracking-[0.2em] px-2 py-1 border-[2px] border-ink">
                    {card.protocol}
                  </span>
                  <div className="w-8 h-8 bg-cream border-[2px] border-ink rounded-full flex items-center justify-center text-ink shadow-hard-sm">
                    <ArrowRight size={16} />
                  </div>
                </div>
                <h3 className="font-instrument text-3xl font-bold mb-4 italic leading-tight">{card.title}</h3>
                <p className="text-[11px] leading-relaxed mb-auto font-medium opacity-90">{card.desc}</p>
                <div className="pt-4 border-t-[2.5px] border-ink flex justify-between items-center text-[9px] font-bold uppercase tracking-[0.2em]">
                  <span>Stage: {card.duration}</span>
                  <ArrowUpRight size={12} />
                </div>
              </motion.div>
            ))}
          </div>
        </section>

        {/* Benefits Section */}
        <section className="bg-cream py-32 border-t-[2.5px] border-ink relative">
          <div className="max-w-screen-2xl mx-auto px-10">
            <div className="flex flex-col items-center mb-16 text-center">
              <span className="bg-sage px-3 py-1 border-[2.5px] border-ink text-xs font-bold uppercase tracking-widest inline-block mb-4 shadow-hard-sm">
                Keuntungan
              </span>
              <h2 className="font-instrument text-5xl md:text-6xl font-bold italic">Benefit Magang di BPS</h2>
              <p className="text-ink/60 mt-4 max-w-xl font-mono text-sm leading-relaxed font-bold">
                Dapatkan pengalaman luar biasa dan tingkatkan kapasitas diri Anda melalui program magang kami yang dirancang secara komprehensif.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
              {[
                { title: 'Pengalaman Nyata', icon: <Briefcase size={32} />, color: 'bg-terra', desc: 'Terlibat langsung dalam pengolahan data riil yang digunakan untuk perumusan kebijakan publik.' },
                { title: 'Sertifikat Resmi', icon: <Award size={32} />, color: 'bg-steel', desc: 'Dapatkan sertifikat magang resmi dari BPS Kota Surabaya sebagai nilai tambah portofolio Anda.' },
                { title: 'Jejaring Profesional', icon: <Users size={32} />, color: 'bg-sage', desc: 'Bangun relasi dengan para ahli statistik, peneliti, dan praktisi data profesional di BPS.' },
                { title: 'Mentoring Eksklusif', icon: <Star size={32} />, color: 'bg-[#EBDCC5]', desc: 'Bimbingan langsung dari instruktur dan pembina magang yang berpengalaman di bidangnya.' }
              ].map((benefit, i) => (
                <motion.div 
                  key={i}
                  initial={{ opacity: 0, y: 20 }}
                  whileInView={{ opacity: 1, y: 0 }}
                  transition={{ delay: i * 0.1 }}
                  viewport={{ once: true }}
                  className="bg-white border-[2.5px] border-ink p-8 shadow-[6px_6px_0_#2C1F14] hover:-translate-y-2 hover:shadow-[10px_10px_0_#2C1F14] transition-all flex flex-col items-center text-center group"
                >
                  <div className={`w-20 h-20 ${benefit.color} border-[2.5px] border-ink rounded-full flex items-center justify-center text-ink shadow-hard-sm mb-6 group-hover:rotate-12 transition-transform`}>
                    {benefit.icon}
                  </div>
                  <h3 className="font-instrument text-2xl font-bold mb-3 italic">{benefit.title}</h3>
                  <p className="font-mono text-[11px] font-bold text-ink/70 leading-relaxed">
                    {benefit.desc}
                  </p>
                </motion.div>
              ))}
            </div>
          </div>
        </section>

        {/* Partner Universitas Section */}
        <section className="bg-sage/10 py-24 border-t-[2.5px] border-ink overflow-hidden">
          <div className="max-w-screen-2xl mx-auto px-10 mb-16">
            <h2 className="font-instrument text-6xl font-bold italic text-center">Partner Universitas</h2>
            <div className="w-24 h-1 bg-terra mx-auto mt-4 border-2 border-ink shadow-hard-sm"></div>
          </div>
          
          <div className="relative flex overflow-x-hidden border-y-[2.5px] border-ink bg-white/50 py-10">
            <div className="animate-marquee flex gap-8 whitespace-nowrap px-4">
              {[...partners, ...partners].map((univ, i) => (
                <div key={i} className="bg-card border-[2.5px] border-ink p-8 shadow-hard-sm flex flex-col items-center justify-center w-72 h-56 shrink-0 transition-transform hover:-translate-y-2 group">
                  <div className="w-24 h-24 mb-6 flex items-center justify-center transition-transform group-hover:scale-110 duration-300">
                    <PartnerLogo name={univ.name} domain={univ.domain} customLogo={univ.customLogo} />
                  </div>
                  <span className="font-mono text-[11px] font-bold uppercase tracking-widest text-center whitespace-normal leading-relaxed">
                    {univ.name}
                  </span>
                </div>
              ))}
            </div>
            
            {/* Gradient Overlays for smooth edges */}
            <div className="absolute inset-y-0 left-0 w-32 bg-gradient-to-r from-[#EBDCC5] to-transparent z-10"></div>
            <div className="absolute inset-y-0 right-0 w-32 bg-gradient-to-l from-[#EBDCC5] to-transparent z-10"></div>
          </div>
        </section>

        {/* Testimonials Section */}
        <section className="bg-ink text-cream py-32 border-t-[2.5px] border-ink relative overflow-hidden">
          <div className="absolute right-[-5%] top-[-10%] opacity-5 pointer-events-none">
            <Quote size={800} />
          </div>
          <div className="max-w-screen-2xl mx-auto px-10 relative z-10">
            <div className="flex flex-col items-center mb-20 text-center">
              <span className="bg-terra text-ink px-3 py-1 border-[2.5px] border-cream text-xs font-bold uppercase tracking-widest inline-block mb-4 shadow-hard-sm">
                Testimonial
              </span>
              <h2 className="font-instrument text-5xl md:text-6xl font-bold italic">Apa Kata Mereka?</h2>
              
              {overallRating > 0 && (
                <div className="mt-6 flex flex-wrap items-center justify-center gap-3 bg-card px-6 py-3 border-[2.5px] border-ink text-ink rounded shadow-hard-sm">
                  <div className="flex -space-x-1">
                    {[...Array(5)].map((_, i) => (
                      <Star key={i} size={18} className={`${i < Math.round(overallRating) ? 'fill-terra text-terra' : 'fill-transparent text-ink/30'}`} strokeWidth={2.5} />
                    ))}
                  </div>
                  <div className="flex items-baseline gap-1 text-ink">
                    <span className="font-display text-2xl leading-none">{overallRating}</span>
                    <span className="font-mono text-[10px] font-bold opacity-60">/ 5.0</span>
                  </div>
                  <div className="h-6 w-px bg-ink/20 mx-2 hidden sm:block"></div>
                  <span className="font-mono text-[10px] uppercase font-bold tracking-widest text-ink/70">Rating Magang</span>
                </div>
              )}

              <div className="w-24 h-1 bg-sage mx-auto mt-6 border-2 border-cream"></div>
            </div>

            <div className="relative flex overflow-x-hidden py-10">
              <div className="animate-marquee flex gap-8 hover:[animation-play-state:paused]">
                {displayTestimonials.map((testi: any, i: number) => (
                  <div 
                    key={i}
                    className="w-[400px] shrink-0 bg-card text-ink border-[2.5px] border-cream p-8 shadow-[6px_6px_0_#FDF8F0] hover:-translate-y-2 hover:shadow-[10px_10px_0_#FDF8F0] transition-all flex flex-col relative whitespace-normal"
                  >
                    <div className="absolute -top-5 -left-5 w-12 h-12 bg-terra border-[2.5px] border-ink rounded-full flex items-center justify-center text-ink shadow-hard-sm">
                      <Quote size={20} className="fill-ink" />
                    </div>
                    <p className="font-instrument text-xl font-bold italic leading-relaxed mb-8 pt-4">
                      "{testi.text}"
                    </p>
                    <div className="mt-auto border-t-[2.5px] border-ink/20 pt-5 flex items-center gap-4">
                      <div className="w-12 h-12 bg-steel border-[2.5px] border-ink shadow-hard-sm rounded-full flex items-center justify-center font-display text-cream text-xl uppercase shrink-0">
                        {testi.name[0]}
                      </div>
                      <div className="flex-1 min-w-0">
                        <h4 className="font-mono text-sm font-bold uppercase truncate">{testi.name}</h4>
                        <p className="font-mono text-[9px] font-bold text-ink/60 uppercase tracking-widest truncate">{testi.univ}</p>
                      </div>
                      {testi.rating && (
                        <div className="flex items-center gap-[2px] shrink-0 bg-white border-[2.5px] border-ink px-2 py-1 shadow-hard-sm">
                          <span className="font-mono text-[11px] font-bold mr-1 leading-none text-ink">{testi.rating}</span>
                          <Star size={12} className="fill-terra text-terra" strokeWidth={3} />
                        </div>
                      )}
                    </div>
                  </div>
                ))}
              </div>

              {/* Gradient Overlays for smooth scrolling edges against dark background */}
              <div className="absolute inset-y-0 left-0 w-32 bg-gradient-to-r from-ink to-transparent z-10 pointer-events-none"></div>
              <div className="absolute inset-y-0 right-0 w-32 bg-gradient-to-l from-ink to-transparent z-10 pointer-events-none"></div>
            </div>
          </div>
        </section>
      </main>

      <footer className="bg-cream py-24 px-10 border-t-[2.5px] border-ink relative overflow-hidden">
        {/* Background Decorative Element */}
        <div className="absolute -bottom-24 -left-24 w-96 h-96 border-[2.5px] border-ink/5 rounded-full pointer-events-none"></div>
        
        <div className="max-w-screen-xl mx-auto flex flex-col items-center text-center relative z-10">
          <motion.h3 
            initial={{ opacity: 0, y: 10 }}
            whileInView={{ opacity: 1, y: 0 }}
            className="font-instrument text-5xl md:text-6xl font-bold mb-12 italic"
          >
            Punya pertanyaan? <span className="text-terra">Hubungi kami</span>
          </motion.h3>
          
          <div className="flex gap-8 mb-16">
            {[
              { icon: <Instagram size={28} />, href: "https://www.instagram.com/bpskotasurabaya/", color: "bg-terra" },
              { icon: <MessageCircle size={28} />, href: "https://wa.me/6282140103578", color: "bg-sage" },
              { icon: <Mail size={28} />, href: "mailto:bps3578@bps.go.id", color: "bg-steel" }
            ].map((social, i) => (
              <motion.a 
                key={i}
                href={social.href}
                target="_blank"
                rel="noopener noreferrer"
                whileHover={{ y: -5, x: -5, boxShadow: "8px 8px 0 #2C1F14" }}
                className={`w-16 h-16 ${social.color} text-cream border-[2.5px] border-ink flex items-center justify-center shadow-hard-sm transition-all`}
              >
                {social.icon}
              </motion.a>
            ))}
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-10 w-full mb-20 border-y-[2.5px] border-ink py-10">
            <div className="flex flex-col gap-2 md:border-r-[2.5px] border-ink md:pr-10">
              <span className="text-[10px] font-bold uppercase tracking-widest text-ink/40 mb-2">Lokasi Kantor</span>
              <p className="font-mono text-sm font-bold leading-relaxed">
                Jl. Ahmad Yani No.152E, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235
              </p>
            </div>
            <div className="flex flex-col gap-2 md:pl-10">
              <span className="text-[10px] font-bold uppercase tracking-widest text-ink/40 mb-2">Kontak Cepat</span>
              <p className="font-mono text-sm font-bold leading-relaxed">
                Telepon: (031) 8296692 <br />
                E-mail: bps3578@bps.go.id
              </p>
            </div>
          </div>

          <div className="flex flex-col md:flex-row justify-between items-center w-full gap-6">
            <div className="font-instrument italic text-2xl font-bold">
              Si<span className="not-italic">book</span>
            </div>
            <div className="flex flex-col items-center gap-2 text-center">
              <div className="bg-ink text-cream px-4 py-2 font-mono text-[9px] font-bold uppercase tracking-[0.3em] shadow-hard-sm border-[2px] border-ink">
                © 2026 BPS Kota Surabaya
              </div>
              <p className="text-[9px] font-mono font-bold uppercase tracking-widest text-ink/50 mb-2">
                All rights reserved.
              </p>
              <a 
                href="https://github.com/Alvi399" 
                target="_blank" 
                rel="noopener noreferrer"
                className="inline-flex items-center gap-2 px-4 py-2 border-[2px] border-ink hover:border-terra bg-white hover:bg-terra hover:text-white transition-all text-ink font-mono text-[9px] font-bold uppercase tracking-[0.2em] shadow-hard-sm group"
              >
                <Star size={12} className="group-hover:fill-white fill-terra text-terra group-hover:text-white transition-colors" />
                Special thanks to Attax & Malvix
              </a>
            </div>
            <div className="flex gap-4">
              <div className="w-3 h-3 bg-terra border-2 border-ink"></div>
              <div className="w-3 h-3 bg-sage border-2 border-ink"></div>
              <div className="w-3 h-3 bg-steel border-2 border-ink"></div>
            </div>
          </div>
        </div>
      </footer>
    </div>
  );
}
