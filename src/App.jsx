import { useMemo, useState } from 'react'
import {
  Bell,
  BookOpen,
  Bot,
  CalendarDays,
  ChevronLeft,
  ChevronRight,
  CirclePlay,
  Clock3,
  Compass,
  FolderHeart,
  Home,
  Lightbulb,
  LockKeyhole,
  Menu,
  MessageCircleQuestion,
  MonitorPlay,
  MoveDown,
  MoveLeft,
  MoveRight,
  MoveUp,
  Play,
  Plus,
  RotateCcw,
  Sparkles,
  Star,
  Trophy,
  Users,
  WandSparkles,
  X,
  Zap,
} from 'lucide-react'

const navigation = [
  { id: 'home', label: 'Beranda', icon: Home },
  { id: 'journey', label: 'Petualangan', icon: Compass },
  { id: 'mission', label: 'Misi', icon: CirclePlay },
  { id: 'projects', label: 'Kreasiku', icon: FolderHeart },
  { id: 'skills', label: 'Kekuatan', icon: Zap },
  { id: 'live', label: 'Live Lab', icon: MonitorPlay },
]

const chapters = [
  { number: 1, title: 'Beri Instruksi Jelas', skills: 'Instruksi · Urutan · Dekomposisi', icon: '🧭', status: 'completed' },
  { number: 2, title: 'Temukan Pola', skills: 'Pola · Pengulangan · Loop', icon: '🧩', status: 'completed' },
  { number: 3, title: 'Buat Benda Bergerak', skills: 'Arah · Posisi · Koordinat', icon: '🚀', status: 'current', progress: 68 },
  { number: 4, title: 'Buat Benda Bereaksi', skills: 'Event · Input · Sebab-akibat', icon: '⚡', status: 'next' },
  { number: 5, title: 'Buat Keputusan Cerdas', skills: 'Kondisi · Logika · Aturan', icon: '🧠', status: 'locked' },
  { number: 6, title: 'Cari & Perbaiki', skills: 'Prediksi · Tes · Debugging', icon: '🐞', status: 'locked' },
  { number: 7, title: 'Gabung & Ciptakan', skills: 'Kreativitas · Pilihan · Kreasi', icon: '🎨', status: 'locked' },
  { number: 8, title: 'Explorer Capstone', skills: 'Bayangkan · Buat · Uji · Tunjukkan', icon: '🏆', status: 'locked' },
]

const projects = [
  { title: 'Robot Pengantar', detail: 'Urutan · Arah', emoji: '🤖', color: 'sky', status: 'Selesai', progress: 100 },
  { title: 'Mesin Tari', detail: 'Pola · Loop', emoji: '🕺', color: 'violet', status: 'Selesai', progress: 100 },
  { title: 'Perburuan Harta', detail: 'Posisi · Arah', emoji: '🗺️', color: 'mint', status: '72% selesai', progress: 72 },
  { title: 'Ruangan Interaktif', detail: 'Event · Input', emoji: '🏠', color: 'orange', status: 'Chapter 4', locked: true },
  { title: 'Hewan Pintar', detail: 'Kondisi · Logika', emoji: '🐾', color: 'pink', status: 'Chapter 5', locked: true },
  { title: 'Proyek Capstone', detail: 'Semua kekuatan', emoji: '🏆', color: 'navy', status: 'Final project', locked: true },
]

const skills = [
  { title: 'Urutan', level: 4, icon: '➡️', color: 'purple', text: 'Menyusun instruksi dalam urutan yang benar.' },
  { title: 'Pola', level: 3, icon: '🧩', color: 'blue', text: 'Menemukan bentuk yang muncul berulang.' },
  { title: 'Loop', level: 3, icon: '🔁', color: 'mint', text: 'Mengulang perintah dengan cara yang ringkas.' },
  { title: 'Posisi', level: 2, icon: '📍', color: 'orange', text: 'Memahami letak dan perpindahan benda.' },
  { title: 'Event', level: 1, icon: '⚡', color: 'yellow', text: 'Membuat sesuatu bereaksi terhadap pemicu.' },
  { title: 'Kondisi', level: 0, icon: '🧠', color: 'pink', text: 'Memilih aksi berdasarkan suatu keadaan.' },
  { title: 'Debugging', level: 0, icon: '🐞', color: 'red', text: 'Mencari dan memperbaiki kesalahan.' },
  { title: 'Kreasi', level: 2, icon: '✨', color: 'navy', text: 'Menggabungkan kemampuan menjadi karya.' },
]

const hints = [
  'Perhatikan letak bintang. Apakah Kibo perlu lebih banyak bergerak ke kanan atau ke atas?',
  'Coba susun beberapa langkah ke kanan terlebih dahulu, lalu tambahkan langkah ke atas.',
  'Gunakan 6 langkah ke kanan dan 4 langkah ke atas. Urutannya boleh kamu coba sendiri!',
]

function ProgressBar({ value, warm = false }) {
  return (
    <div className="progress-track" aria-label={`Progres ${value}%`}>
      <span className={warm ? 'warm' : ''} style={{ width: `${value}%` }} />
    </div>
  )
}

function Logo() {
  return (
    <div className="logo">
      <div className="logo-mark"><Sparkles size={22} strokeWidth={2.6} /></div>
      <div>
        <strong>Explorer</strong>
        <span>Digital Creator Journey</span>
      </div>
    </div>
  )
}

function App() {
  const [activeView, setActiveView] = useState('home')
  const [sidebarOpen, setSidebarOpen] = useState(false)
  const [notificationsOpen, setNotificationsOpen] = useState(false)
  const [hintLevel, setHintLevel] = useState(0)
  const [commands, setCommands] = useState([])
  const [isRunning, setIsRunning] = useState(false)
  const [toast, setToast] = useState('')

  const activeLabel = navigation.find((item) => item.id === activeView)?.label

  const navigate = (id) => {
    setActiveView(id)
    setSidebarOpen(false)
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }

  const addCommand = (direction) => {
    if (commands.length < 10) setCommands((current) => [...current, direction])
  }

  const runCommands = () => {
    if (!commands.length) {
      setToast('Tambahkan beberapa langkah dulu, ya!')
      return
    }
    setIsRunning(true)
    window.setTimeout(() => {
      setIsRunning(false)
      const right = commands.filter((command) => command === 'right').length
      const up = commands.filter((command) => command === 'up').length
      setToast(right >= 4 && up >= 2 ? 'Hebat! Kibo semakin dekat dengan bintang! ⭐' : 'Percobaan bagus! Coba tambah langkah ke kanan dan ke atas.')
    }, 900)
  }

  const showToast = (message) => {
    setToast(message)
    window.setTimeout(() => setToast(''), 2800)
  }

  return (
    <div className="app-shell">
      <aside className={`sidebar ${sidebarOpen ? 'open' : ''}`}>
        <div className="sidebar-top">
          <Logo />
          <button className="mobile-close" onClick={() => setSidebarOpen(false)} aria-label="Tutup menu"><X size={20} /></button>
        </div>
        <nav className="side-nav" aria-label="Navigasi utama">
          <span className="nav-caption">MENU UTAMA</span>
          {navigation.map(({ id, label, icon: Icon }) => (
            <button className={activeView === id ? 'active' : ''} key={id} onClick={() => navigate(id)}>
              <Icon size={20} strokeWidth={activeView === id ? 2.5 : 2} />
              <span>{label}</span>
              {id === 'live' && <i className="nav-dot" />}
            </button>
          ))}
        </nav>
        <div className="sidebar-progress">
          <div className="orbit-icon"><Trophy size={20} /></div>
          <span>PROGRES EXPLORER</span>
          <strong>42% selesai</strong>
          <ProgressBar value={42} />
          <small>Chapter 3 dari 8</small>
        </div>
        <button className="help-link" onClick={() => showToast('Kibo siap membantu petualanganmu!')}>
          <MessageCircleQuestion size={19} /> Pusat Bantuan
        </button>
      </aside>

      {sidebarOpen && <button className="sidebar-backdrop" onClick={() => setSidebarOpen(false)} aria-label="Tutup menu" />}

      <main className="main-content">
        <header className="topbar">
          <div className="top-title">
            <button className="menu-button" onClick={() => setSidebarOpen(true)} aria-label="Buka menu"><Menu size={22} /></button>
            <div><span>Stage 1 · Explorer</span><h1>{activeLabel}</h1></div>
          </div>
          <div className="top-actions">
            <button className="notification-button" onClick={() => setNotificationsOpen((value) => !value)} aria-label="Notifikasi">
              <Bell size={20} />
              <span />
            </button>
            <button className="profile-pill" onClick={() => showToast('Profil Raka')}>
              <div className="avatar">👦🏻</div>
              <div><strong>Raka</strong><span>Explorer Lv. 3</span></div>
              <ChevronRight size={16} />
            </button>
          </div>
          {notificationsOpen && (
            <div className="notification-popover">
              <div><strong>Notifikasi</strong><button onClick={() => setNotificationsOpen(false)}><X size={16} /></button></div>
              <p><span>🎉</span><b>Kekuatan baru terbuka!</b><small>Kamu sekarang bisa menggunakan Posisi.</small></p>
              <p><span>📅</span><b>Live Lab hari Sabtu</b><small>Jangan lupa siapkan kertas dan pensil.</small></p>
            </div>
          )}
        </header>

        {activeView === 'home' && <HomeView navigate={navigate} />}
        {activeView === 'journey' && <JourneyView navigate={navigate} />}
        {activeView === 'mission' && (
          <MissionView
            commands={commands}
            setCommands={setCommands}
            addCommand={addCommand}
            runCommands={runCommands}
            isRunning={isRunning}
            hintLevel={hintLevel}
            setHintLevel={setHintLevel}
          />
        )}
        {activeView === 'projects' && <ProjectsView showToast={showToast} />}
        {activeView === 'skills' && <SkillsView />}
        {activeView === 'live' && <LiveView showToast={showToast} />}
      </main>

      <nav className="bottom-nav" aria-label="Navigasi mobile">
        {navigation.slice(0, 5).map(({ id, label, icon: Icon }) => (
          <button className={activeView === id ? 'active' : ''} key={id} onClick={() => navigate(id)}>
            <Icon size={21} /><span>{label === 'Petualangan' ? 'Journey' : label}</span>
          </button>
        ))}
      </nav>

      {toast && <div className="toast"><Bot size={20} /><span>{toast}</span><button onClick={() => setToast('')}><X size={15} /></button></div>}
    </div>
  )
}

function HomeView({ navigate }) {
  return (
    <section className="view">
      <div className="hero">
        <div className="hero-copy">
          <div className="eyebrow"><Zap size={14} fill="currentColor" /> LANJUTKAN PETUALANGANMU</div>
          <h2>Siap membawa Kibo melintasi galaksi?</h2>
          <p>Hari ini kamu akan belajar bagaimana posisi dan arah membantu kita mengendalikan dunia digital.</p>
          <div className="hero-actions">
            <button className="button primary" onClick={() => navigate('mission')}>Lanjutkan Misi <ChevronRight size={18} /></button>
            <button className="button glass" onClick={() => navigate('journey')}>Buka Peta Petualangan</button>
          </div>
        </div>
        <div className="hero-visual" aria-hidden="true">
          <div className="planet planet-one" />
          <div className="planet planet-two" />
          <div className="tiny-star star-one">✦</div>
          <div className="tiny-star star-two">✦</div>
          <div className="mascot">
            <div className="antenna"><i /></div>
            <div className="mascot-face"><i /><i /><span /></div>
            <div className="mascot-body"><Sparkles size={25} /></div>
          </div>
          <div className="floating-chip chip-skill"><Star size={15} fill="#ffb84d" /> 12 Kekuatan</div>
          <div className="floating-chip chip-streak">🔥 4 Hari Beruntun</div>
        </div>
      </div>

      <div className="stat-grid">
        <Stat icon={<Compass />} label="Petualangan" value="42%" note="Chapter 3 aktif" color="purple" />
        <Stat icon={<BookOpen />} label="Misi Selesai" value="18" note="+3 minggu ini" color="blue" />
        <Stat icon={<WandSparkles />} label="Kreasi" value="5" note="1 karya baru" color="mint" />
        <Stat icon={<Zap />} label="Kekuatan" value="12" note="2 baru terbuka" color="orange" />
      </div>

      <div className="dashboard-grid">
        <article className="panel continue-panel">
          <PanelHeading title="Lanjutkan Belajar" subtitle="Misi berikutnya sudah siap." action="Lihat journey" onClick={() => navigate('journey')} />
          <button className="continue-mission" onClick={() => navigate('mission')}>
            <div className="mission-art"><div className="mini-space">🪐<span>🚀</span></div></div>
            <div className="continue-info">
              <span className="pill">CHAPTER 3 · MISI 4</span>
              <h3>Kenalan dengan X & Y</h3>
              <p>Bantu Kibo memahami posisi horizontal dan vertikal.</p>
              <ProgressBar value={68} />
              <small>68% progres chapter</small>
            </div>
            <div className="round-arrow"><ChevronRight /></div>
          </button>
        </article>

        <article className="panel power-panel">
          <PanelHeading title="Kekuatanku" subtitle="Kemampuanmu terus bertumbuh." />
          <div className="power-list">
            {[
              ['Urutan', 82, '4/5'],
              ['Pola', 68, '3/5'],
              ['Loop', 62, '3/5'],
              ['Posisi', 44, '2/5'],
            ].map(([label, value, level]) => (
              <div className="power-row" key={label}><span>{label}</span><ProgressBar value={value} /><b>{level}</b></div>
            ))}
          </div>
          <button className="text-link" onClick={() => navigate('skills')}>Lihat semua kekuatan <ChevronRight size={15} /></button>
        </article>
      </div>

      <article className="panel recent-panel">
        <PanelHeading title="Kreasi Terbaru" subtitle="Karya yang sudah kamu buat." action="Lihat semua" onClick={() => navigate('projects')} />
        <div className="recent-projects">
          {projects.slice(0, 3).map((project) => <ProjectCard project={project} key={project.title} compact />)}
        </div>
      </article>
    </section>
  )
}

function Stat({ icon, label, value, note, color }) {
  return (
    <article className="stat-card">
      <div className={`stat-icon ${color}`}>{icon}</div>
      <div><span>{label}</span><strong>{value}</strong><small>{note}</small></div>
    </article>
  )
}

function PanelHeading({ title, subtitle, action, onClick }) {
  return (
    <div className="panel-heading">
      <div><h2>{title}</h2><p>{subtitle}</p></div>
      {action && <button onClick={onClick}>{action} <ChevronRight size={15} /></button>}
    </div>
  )
}

function JourneyView({ navigate }) {
  return (
    <section className="view">
      <div className="page-intro journey-header">
        <div><span className="section-kicker">PETA PETUALANGAN</span><h2>Jelajahi 8 chapter luar biasa</h2><p>Setiap chapter membuka kekuatan baru untuk membantumu mencipta.</p></div>
        <div className="overall-progress"><div><span>Progres keseluruhan</span><strong>42%</strong></div><ProgressBar value={42} /></div>
      </div>
      <div className="journey-map">
        <div className="journey-path" />
        {chapters.map((chapter, index) => (
          <article
            className={`chapter-card ${chapter.status}`}
            key={chapter.number}
            onClick={() => chapter.status === 'current' && navigate('mission')}
          >
            <div className="chapter-top">
              <div className="chapter-icon">{chapter.icon}</div>
              <span>CHAPTER {chapter.number}</span>
              {chapter.status === 'locked' && <LockKeyhole size={17} />}
              {chapter.status === 'completed' && <div className="complete-check">✓</div>}
            </div>
            <h3>{chapter.title}</h3>
            <p>{chapter.skills}</p>
            <div className="chapter-bottom">
              {chapter.status === 'current' && <><ProgressBar value={chapter.progress} /><b>{chapter.progress}% · SEDANG DIJALANI</b></>}
              {chapter.status === 'completed' && <b>✓ SELESAI</b>}
              {chapter.status === 'next' && <b>TERBUKA BERIKUTNYA</b>}
              {chapter.status === 'locked' && <b>TERKUNCI</b>}
            </div>
            {index < chapters.length - 1 && <div className="path-node" />}
          </article>
        ))}
      </div>
    </section>
  )
}

function MissionView({ commands, setCommands, addCommand, runCommands, isRunning, hintLevel, setHintLevel }) {
  const commandIcons = { up: '↑', right: '→', down: '↓', left: '←' }
  const robotTransform = useMemo(() => {
    const right = commands.filter((command) => command === 'right').length
    const left = commands.filter((command) => command === 'left').length
    const up = commands.filter((command) => command === 'up').length
    const down = commands.filter((command) => command === 'down').length
    return `translate(${Math.max(-10, Math.min(220, (right - left) * 28))}px, ${Math.max(-145, Math.min(15, (down - up) * 28))}px)`
  }, [commands])

  return (
    <section className="view mission-page">
      <div className="mission-breadcrumb"><button><ChevronLeft size={17} /> Kembali</button><span>Chapter 3 · Misi 4 dari 8</span></div>
      <div className="mission-grid">
        <article className="mission-workspace">
          <div className="mission-workspace-top">
            <div><span>CHAPTER 3 · BUAT BENDA BERGERAK</span><h2>Kenalan dengan X & Y</h2></div>
            <div className="stepper">{[1, 2, 3, 4, 5].map((step) => <i className={step <= 2 ? 'done' : step === 3 ? 'active' : ''} key={step} />)}</div>
          </div>
          <div className="challenge-box">
            <div className="kibo-prompt"><div className="prompt-bot"><Bot /></div><p><b>Kibo butuh bantuanmu!</b><span>Susun langkah agar Kibo mencapai bintang tanpa menyentuh asteroid.</span></p></div>
            <div className="playfield">
              <div className="grid-axis x-axis">X →</div><div className="grid-axis y-axis">Y ↑</div>
              <div className={`play-robot ${isRunning ? 'running' : ''}`} style={{ transform: robotTransform }}>🤖</div>
              <div className="play-star">⭐</div>
              <div className="asteroid asteroid-one">☄️</div><div className="asteroid asteroid-two">☄️</div>
            </div>
            <div className="command-area">
              <div className="command-buttons">
                <button onClick={() => addCommand('up')}><MoveUp /></button>
                <button onClick={() => addCommand('left')}><MoveLeft /></button>
                <button onClick={() => addCommand('down')}><MoveDown /></button>
                <button onClick={() => addCommand('right')}><MoveRight /></button>
              </div>
              <div className="command-sequence">
                <span>LANGKAHMU</span>
                <div>{commands.length ? commands.map((command, index) => <i key={`${command}-${index}`}>{commandIcons[command]}</i>) : <small>Klik tombol arah untuk menyusun langkah</small>}</div>
              </div>
              <div className="run-actions">
                <button className="reset-button" onClick={() => setCommands([])}><RotateCcw size={18} /></button>
                <button className="run-button" onClick={runCommands} disabled={isRunning}><Play size={17} fill="currentColor" /> {isRunning ? 'Berjalan...' : 'Jalankan'}</button>
              </div>
            </div>
          </div>
        </article>

        <aside className="mission-aside">
          <article className="side-panel goal-card">
            <div className="side-title"><div className="side-icon purple"><Trophy /></div><div><span>TUJUAN MISI</span><h3>Apa yang dipelajari?</h3></div></div>
            <p>Pahami bahwa posisi berubah ketika benda bergerak secara horizontal atau vertikal.</p>
            <div className="skill-pills"><span>Posisi</span><span>Arah</span><span>Prediksi</span></div>
          </article>
          <article className="side-panel hint-card">
            <div className="side-title"><div className="side-icon yellow"><Lightbulb /></div><div><span>BUTUH BANTUAN?</span><h3>Petunjuk dari Kibo</h3></div></div>
            <div className="hint-message">
              <Bot size={21} />
              <p>{hintLevel ? hints[Math.min(hintLevel - 1, hints.length - 1)] : 'Coba dulu tanpa bantuan. Kalau buntu, aku punya petunjuk kecil untukmu.'}</p>
            </div>
            <button className="hint-button" onClick={() => setHintLevel((level) => Math.min(level + 1, hints.length))}>
              <Lightbulb size={17} /> {hintLevel ? 'Petunjuk berikutnya' : 'Beri aku petunjuk'}
            </button>
            <small>Petunjuk digunakan: {hintLevel} dari {hints.length}</small>
          </article>
          <article className="side-panel progress-card">
            <div className="side-title"><div className="side-icon mint"><Zap /></div><div><span>PROGRES MISI</span><h3>Terus mencoba!</h3></div></div>
            <div className="mini-metric"><span>Percobaan</span><b>3 dari 4</b></div><ProgressBar value={75} />
            <div className="mini-metric"><span>Petunjuk</span><b>{hintLevel} digunakan</b></div><ProgressBar value={hintLevel * 33} warm />
          </article>
        </aside>
      </div>
    </section>
  )
}

function ProjectsView({ showToast }) {
  return (
    <section className="view">
      <div className="page-intro split-intro">
        <div><span className="section-kicker">PORTOFOLIOKU</span><h2>Kreasi yang kubuat</h2><p>Semua ide, eksperimen, dan proyek kerenmu tersimpan di sini.</p></div>
        <button className="button purple" onClick={() => showToast('Sandbox baru siap dibuat!')}><Plus size={18} /> Buat di Sandbox</button>
      </div>
      <div className="project-filter"><button className="active">Semua Kreasi <span>6</span></button><button>Selesai <span>2</span></button><button>Sedang Dibuat <span>1</span></button><button>Terkunci <span>3</span></button></div>
      <div className="project-gallery">
        {projects.map((project) => <ProjectCard project={project} key={project.title} showToast={showToast} />)}
      </div>
    </section>
  )
}

function ProjectCard({ project, compact = false, showToast }) {
  return (
    <article className={`project-card ${compact ? 'compact' : ''} ${project.locked ? 'locked' : ''}`}>
      <div className={`project-cover ${project.color}`}>
        <div className="project-stars">✦　·　✦</div>
        <span>{project.emoji}</span>
        {project.locked && <div className="cover-lock"><LockKeyhole size={20} /></div>}
        {!project.locked && project.progress === 100 && <div className="cover-complete">✓</div>}
      </div>
      <div className="project-meta">
        <div><h3>{project.title}</h3><p>{project.detail}</p></div>
        {!compact && !project.locked && <button onClick={() => showToast?.(`Membuka ${project.title}`)}><ChevronRight /></button>}
      </div>
      {!compact && <div className="project-status"><span className={project.locked ? 'locked-label' : project.progress === 100 ? 'complete-label' : 'active-label'}>{project.locked && <LockKeyhole size={12} />}{project.status}</span>{project.progress && project.progress < 100 ? <ProgressBar value={project.progress} /> : null}</div>}
    </article>
  )
}

function SkillsView() {
  return (
    <section className="view">
      <div className="skills-banner">
        <div><span className="section-kicker light">KEKUATAN EXPLORER</span><h2>Setiap mencoba, kamu makin kuat!</h2><p>Kekuatan tumbuh saat kamu menyelesaikan misi, tantangan, dan proyek baru.</p></div>
        <div className="power-score"><div><Zap size={28} fill="currentColor" /></div><span>TOTAL KEKUATAN</span><strong>12 <small>/ 40</small></strong></div>
      </div>
      <div className="skill-summary"><span><i className="unlocked-dot" /> 5 terbuka</span><span><i className="learning-dot" /> 3 sedang dilatih</span><span><i className="locked-dot" /> 3 belum terbuka</span></div>
      <div className="skills-grid">
        {skills.map((skill) => (
          <article className={`skill-card ${skill.level === 0 ? 'locked' : ''}`} key={skill.title}>
            <div className={`skill-illustration ${skill.color}`}>{skill.icon}{skill.level === 0 && <span><LockKeyhole size={16} /></span>}</div>
            <h3>{skill.title}</h3><p>{skill.text}</p>
            <div className="mastery"><span>TINGKAT KEKUATAN</span><div>{[1, 2, 3, 4, 5].map((star) => <Star key={star} size={17} fill={star <= skill.level ? 'currentColor' : 'none'} className={star <= skill.level ? 'filled' : ''} />)}</div></div>
            <small>{skill.level ? `Level ${skill.level} · ${skill.level >= 3 ? 'Bisa mandiri' : 'Sedang dilatih'}` : 'Terbuka di chapter berikutnya'}</small>
          </article>
        ))}
      </div>
    </section>
  )
}

function LiveView({ showToast }) {
  return (
    <section className="view">
      <div className="live-hero">
        <div className="live-copy">
          <div className="live-badge"><i /> LIVE LAB BERIKUTNYA</div>
          <h2>Make Things Move Lab</h2>
          <p>Bawa ide Treasure Hunt-mu. Kita akan mencoba, debug, dan melihat cara teman lain menyelesaikan tantangan yang sama.</p>
          <div className="live-mentor"><div className="mentor-avatar">👩🏻‍💻</div><div><span>MENTORMU</span><strong>Kak Dita</strong></div><div className="participant-avatars"><i>👦🏻</i><i>👧🏻</i><i>🧒🏻</i><b>+3</b></div></div>
        </div>
        <div className="live-details">
          <div><CalendarDays /><span>HARI & TANGGAL<strong>Sabtu, 29 Agustus</strong></span></div>
          <div><Clock3 /><span>WAKTU<strong>10:00 – 10:55 WIB</strong></span></div>
          <div><Users /><span>PESERTA<strong>6 Explorer</strong></span></div>
          <button onClick={() => showToast('Ruang Live Lab akan terbuka 10 menit sebelum mulai.')}><MonitorPlay size={18} /> Masuk Live Lab</button>
          <small>Ruang terbuka 10 menit sebelum mulai</small>
        </div>
      </div>
      <div className="live-grid">
        <article className="panel checklist-card">
          <PanelHeading title="Sebelum Live Lab" subtitle="Persiapan singkat agar kamu siap beraksi." />
          {[
            ['Selesaikan Misi 3', true],
            ['Coba Challenge Space Delivery', false],
            ['Siapkan kertas dan pensil', false],
            ['Pikirkan 1 pertanyaan untuk mentor', false],
          ].map(([label, checked], index) => <label key={label}><input type="checkbox" defaultChecked={checked} /><span>{label}</span><small>{index === 0 ? 'Selesai' : `${index + 4} menit`}</small></label>)}
        </article>
        <article className="panel mentor-note">
          <div className="quote-icon">“</div>
          <span>CATATAN MENTOR TERAKHIR</span>
          <blockquote>Raka mulai bisa mencoba beberapa cara sebelum meminta bantuan. Minggu ini, coba fokus pada posisi dan arah dengan lebih teliti.</blockquote>
          <div><div className="mentor-avatar small">👩🏻‍💻</div><p><strong>Kak Dita</strong><span>Live Lab · 22 Agustus</span></p></div>
        </article>
      </div>
      <article className="panel previous-labs">
        <PanelHeading title="Live Lab Sebelumnya" subtitle="Lihat kembali petualangan bersama mentor." />
        <div className="lab-row"><div className="lab-date"><strong>22</strong><span>AGU</span></div><div><h3>Pattern & Loop Playground</h3><p>Chapter 2 · 55 menit · Hadir</p></div><button onClick={() => showToast('Membuka rangkuman Live Lab')}><BookOpen size={17} /> Lihat rangkuman</button></div>
      </article>
    </section>
  )
}

export default App
