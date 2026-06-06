import { Link, usePage } from '@inertiajs/react';
import { 
  LayoutDashboard, 
  ClipboardList, 
  Calendar, 
  FileText, 
  Plus,
  LogOut,
  User,
  MessageSquareHeart,
  Lock
} from 'lucide-react';
import { motion } from 'motion/react';

const SidebarItem = ({ to, icon: Icon, label, active, onClick }: { to: string, icon: any, label: string, active: boolean, onClick?: () => void }) => (
  <Link href={to} className="w-full" onClick={onClick}>
    <motion.div 
      whileTap={{ scale: 0.98 }}
      className={`flex items-center gap-3 px-4 py-3 rounded font-mono text-[11px] font-bold tracking-widest uppercase transition-all duration-200 border-2 ${
        active 
          ? 'bg-terra text-cream border-cream shadow-hard-sm' 
          : 'text-[#A69B8F] hover:text-cream hover:bg-[#3D2E22] border-transparent'
      }`}
    >
      <span className={`w-2 h-2 rounded-full border border-ink ${active ? 'bg-cream' : 'bg-current opacity-50'}`} />
      <span>{label}</span>
    </motion.div>
  </Link>
);

export default function Sidebar({ isOpen, onNavClick }: { isOpen: boolean, onNavClick?: () => void }) {
  const { url, props } = usePage<any>();
  const location = { pathname: url };
  const canAccessTestimoni = props.auth?.canAccessTestimoni || false;
  
  return (
    <motion.aside 
      initial={false}
      animate={{ 
        width: isOpen ? 280 : 0,
        opacity: isOpen ? 1 : 0,
        x: isOpen ? 0 : -20
      }}
      transition={{ type: "spring", stiffness: 300, damping: 30 }}
      className="bg-ink text-cream border-r-[3px] border-ink flex flex-col pt-8 pb-6 h-screen sticky top-0 overflow-hidden whitespace-nowrap shadow-2xl lg:shadow-none"
    >
      <div className="px-6 mb-12 border-b-2 border-[#4A3D32] pb-8 min-w-[280px]">
        <Link href="/" onClick={onNavClick} className="block mb-4">
          <img src="/sibook-logo.svg" alt="Sibook Logo" className="h-12 w-auto invert brightness-0" />
        </Link>
        <div className="text-[10px] tracking-[0.2em] text-[#A69B8F] uppercase font-mono">
          The Archive <br/>
          <span className="opacity-60">v3.3.0</span>
        </div>
      </div>
      
      <nav className="flex-1 px-4 flex flex-col gap-2 min-w-[280px]">
        <SidebarItem 
          to="/dashboard" 
          icon={LayoutDashboard} 
          label="Dashboard" 
          active={location.pathname === '/dashboard'} 
          onClick={onNavClick}
        />
        <SidebarItem 
          to="/presensi" 
          icon={User} 
          label="Presensi" 
          active={location.pathname === '/presensi'} 
          onClick={onNavClick}
        />
        <SidebarItem 
          to="/logbook" 
          icon={ClipboardList} 
          label="Logbook" 
          active={location.pathname === '/logbook'} 
          onClick={onNavClick}
        />
        <SidebarItem 
          to="/perizinan" 
          icon={FileText} 
          label="Perizinan" 
          active={location.pathname === '/perizinan'} 
          onClick={onNavClick}
        />
        <SidebarItem 
          to="/testimoni" 
          icon={MessageSquareHeart} 
          label="Testimoni" 
          active={location.pathname === '/testimoni'} 
          onClick={onNavClick}
        />
      </nav>
      
      <div className="px-4 mt-auto flex flex-col gap-4 min-w-[280px]">
        <Link 
          href="/logout" 
          method="post" 
          as="button"
          onClick={() => {
            if (onNavClick) onNavClick();
            // Optional: fallback visual feedback since post handles redirect
          }}
          className="w-full"
        >
          <motion.div 
            whileTap={{ scale: 0.98 }}
            className="flex items-center gap-3 px-4 py-3 rounded font-mono text-[11px] font-bold tracking-widest uppercase transition-all duration-200 border-2 text-[#A69B8F] hover:text-terra hover:bg-[#3D2E22] border-transparent"
          >
            <LogOut size={16} />
            Keluar Sistem
          </motion.div>
        </Link>
      </div>
    </motion.aside>
  );
}
