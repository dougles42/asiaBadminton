import React from "react";
import { motion } from "framer-motion";
import { Menu, Search, Trophy, CalendarDays, Play, ChevronRight, ArrowRight, Users, MapPin, BarChart3 } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Tabs, TabsList, TabsTrigger, TabsContent } from "@/components/ui/tabs";
import { Input } from "@/components/ui/input";

/**
 * WorldAquatics-inspired homepage, themed for Badminton with BWF colorway.
 * Tech: React + Tailwind + shadcn/ui + framer-motion + lucide-react
 *
 * Notes:
 * - Replace placeholder images/logos with your assets.
 * - Colors are driven by CSS vars below to mimic BWF vibe (red/black/white).
 * - Sections included: Nav, Hero, Live Ticker, Rankings, Events, News, Athletes, Videos, Newsletter, Footer.
 * - Fully responsive, grid-based layout, soft shadows, rounded corners.
 */

const theme = {
  red: "#D71920", // BWF primary red
  dark: "#111111",
  charcoal: "#1A1A1A",
  gray: "#6B7280",
  light: "#F5F7FA",
  white: "#FFFFFF",
};

const navItems = [
  { label: "News", href: "#news" },
  { label: "Rankings", href: "#rankings" },
  { label: "Events", href: "#events" },
  { label: "Athletes", href: "#athletes" },
  { label: "Videos", href: "#videos" },
];

const tickerItems = [
  { tour: "World Tour Super 1000", match: "Axelsen vs Ginting", score: "21-18, 12-14 (LIVE)", court: "Court 1" },
  { tour: "World Championships", match: "Okuhara vs Tai Tzu Ying", score: "11-21, 21-19, 6-4", court: "Court 2" },
  { tour: "World Tour Finals", match: "Ahsan/Setiawan vs Lee/Wang", score: "Game 1 18-21", court: "Main" },
];

const rankings = {
  ms: [
    { rank: 1, athlete: "Viktor Axelsen", nation: "DEN", points: 98765 },
    { rank: 2, athlete: "Anthony S. Ginting", nation: "INA", points: 95123 },
    { rank: 3, athlete: "Shi Yu Qi", nation: "CHN", points: 93450 },
    { rank: 4, athlete: "Kunlavut Vitidsarn", nation: "THA", points: 91010 },
    { rank: 5, athlete: "Kodai Naraoka", nation: "JPN", points: 89999 },
  ],
  ws: [
    { rank: 1, athlete: "An Se Young", nation: "KOR", points: 100120 },
    { rank: 2, athlete: "Chen Yufei", nation: "CHN", points: 97330 },
    { rank: 3, athlete: "Akane Yamaguchi", nation: "JPN", points: 95200 },
    { rank: 4, athlete: "Tai Tzu Ying", nation: "TPE", points: 93440 },
    { rank: 5, athlete: "Carolina Marin", nation: "ESP", points: 91110 },
  ],
  md: [
    { rank: 1, athlete: "Liang/Wang", nation: "CHN", points: 100010 },
    { rank: 2, athlete: "Alfian/Ardianto", nation: "INA", points: 99010 },
    { rank: 3, athlete: "Astrup/Rasmussen", nation: "DEN", points: 96000 },
    { rank: 4, athlete: "Lee/Yang", nation: "TPE", points: 94020 },
    { rank: 5, athlete: "Ong/Teo", nation: "MAS", points: 92000 },
  ],
};

const events = [
  {
    name: "Malaysia Open Super 1000",
    date: "Jan 10–15, 2026",
    city: "Kuala Lumpur",
    country: "Malaysia",
    venue: "Axiata Arena",
  },
  {
    name: "All England Open Super 1000",
    date: "Mar 12–17, 2026",
    city: "Birmingham",
    country: "United Kingdom",
    venue: "Utilita Arena",
  },
  {
    name: "Indonesia Open Super 1000",
    date: "Jun 4–9, 2026",
    city: "Jakarta",
    country: "Indonesia",
    venue: "Istora Senayan",
  },
];

const news = [
  {
    title: "Axelsen seals dramatic comeback in KL",
    img: "https://images.unsplash.com/photo-1603297631952-6f8ae71e5a8f?q=80&w=1200&auto=format&fit=crop",
    tag: "Tournament",
  },
  {
    title: "Yamaguchi returns to training after injury layoff",
    img: "https://images.unsplash.com/photo-1517649763962-0c623066013b?q=80&w=1200&auto=format&fit=crop",
    tag: "Injury Update",
  },
  {
    title: "Rising stars to watch in 2026",
    img: "https://images.unsplash.com/photo-1534158914592-062992fbe900?q=80&w=1200&auto=format&fit=crop",
    tag: "Feature",
  },
  {
    title: "Doubles tactics: rotation and pressure",
    img: "https://images.unsplash.com/photo-1518602164572-7113fb901438?q=80&w=1200&auto=format&fit=crop",
    tag: "Analysis",
  },
];

const athletes = [
  { name: "Viktor Axelsen", nation: "DEN", img: "https://images.unsplash.com/photo-1535463731090-e34f4a6e4faf?q=80&w=1200&auto=format&fit=crop" },
  { name: "An Se Young", nation: "KOR", img: "https://images.unsplash.com/photo-1551434678-e076c223a692?q=80&w=1200&auto=format&fit=crop" },
  { name: "Lee Zii Jia", nation: "MAS", img: "https://images.unsplash.com/photo-1541244460334-09655e270e68?q=80&w=1200&auto=format&fit=crop" },
  { name: "Tai Tzu Ying", nation: "TPE", img: "https://images.unsplash.com/photo-1534126511673-b6899657816a?q=80&w=1200&auto=format&fit=crop" },
  { name: "Carolina Marin", nation: "ESP", img: "https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?q=80&w=1200&auto=format&fit=crop" },
];

const videos = [
  { title: "Best Rallies – 2025", duration: "5:42", img: "https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=1200&auto=format&fit=crop" },
  { title: "Training with Champions", duration: "8:10", img: "https://images.unsplash.com/photo-1506321806993-0e39f809ae59?q=80&w=1200&auto=format&fit=crop" },
  { title: "Mic'd Up: Coach's Corner", duration: "10:01", img: "https://images.unsplash.com/photo-1502810190503-8300278f1fed?q=80&w=1200&auto=format&fit=crop" },
];

function Logo() {
  return (
    <div className="flex items-center gap-2">
      <div className="h-8 w-8 rounded-tr-2xl rounded-bl-2xl" style={{ background: theme.red }} />
      <span className="font-bold tracking-wide text-white">WorldBadminton</span>
    </div>
  );
}

function Nav() {
  return (
    <header className="sticky top-0 z-50 border-b border-white/10 backdrop-blur supports-[backdrop-filter]:bg-white/10" style={{ background: "rgba(0,0,0,0.45)" }}>
      <div className="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">
        <Logo />
        <nav className="hidden gap-6 md:flex">
          {navItems.map((item) => (
            <a key={item.label} href={item.href} className="text-sm font-medium text-white/90 hover:text-white">
              {item.label}
            </a>
          ))}
        </nav>
        <div className="flex items-center gap-2">
          <div className="hidden items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 md:flex">
            <Search className="h-4 w-4 text-white/70" />
            <input className="w-40 bg-transparent text-sm text-white placeholder-white/50 focus:outline-none" placeholder="Search players, events" />
          </div>
          <Button className="rounded-full bg-white text-black hover:bg-white/90">Sign In</Button>
          <Button variant="ghost" className="text-white md:hidden">
            <Menu />
          </Button>
        </div>
      </div>
    </header>
  );
}

function Hero() {
  return (
    <section className="relative">
      <div className="absolute inset-0" aria-hidden>
        <img
          src="https://images.unsplash.com/photo-1521417531039-7bf0d6f2d0f0?q=80&w=2400&auto=format&fit=crop"
          alt="Badminton hero"
          className="h-[560px] w-full object-cover"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent" />
      </div>
      <div className="relative mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 py-24 md:grid-cols-2">
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6 }}>
          <Badge className="mb-4 rounded-full bg-white/10 px-3 py-1 text-white">Official Site</Badge>
          <h1 className="mb-4 text-4xl font-extrabold tracking-tight text-white md:text-6xl">
            The Home of World Badminton
          </h1>
          <p className="mb-6 max-w-xl text-white/80">
            News, rankings, live scores and events from the global badminton circuit.
          </p>
          <div className="flex flex-wrap gap-3">
            <Button className="rounded-full bg-[var(--brand)] px-6 text-white hover:opacity-90" style={{ ['--brand' as any]: theme.red }}>
              Explore Rankings <ArrowRight className="ml-2 h-4 w-4" />
            </Button>
            <Button variant="secondary" className="rounded-full border border-white/20 bg-white/10 text-white hover:bg-white/20">
              Watch Highlights <Play className="ml-2 h-4 w-4" />
            </Button>
          </div>
        </motion.div>
        <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, delay: 0.1 }} className="mt-10 md:mt-0">
          <Card className="rounded-2xl border-white/10 bg-white/10 text-white shadow-xl backdrop-blur">
            <CardHeader className="flex flex-row items-center justify-between">
              <CardTitle className="flex items-center gap-2 text-white">
                <Trophy className="h-5 w-5" /> Live Scores
              </CardTitle>
              <Button size="sm" className="rounded-full bg-white text-black hover:bg-white/90">All Matches</Button>
            </CardHeader>
            <CardContent>
              <div className="relative overflow-hidden">
                <div className="animate-[scroll_20s_linear_infinite] whitespace-nowrap [--gap:2rem]">
                  {tickerItems.map((t, i) => (
                    <span key={i} className="mr-8 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-sm">
                      <Badge className="bg-white/15 text-white">{t.tour}</Badge>
                      <span>{t.match}</span>
                      <span className="text-white/70">{t.score}</span>
                      <span className="inline-flex items-center text-white/60"><CalendarDays className="mr-1 h-4 w-4" />{t.court}</span>
                    </span>
                  ))}
                </div>
              </div>
              <style>{`
                @keyframes scroll {
                  0% { transform: translateX(0); }
                  100% { transform: translateX(-50%); }
                }
              `}</style>
            </CardContent>
          </Card>
        </motion.div>
      </div>
    </section>
  );
}

function Rankings() {
  const Row = ({ r }: any) => (
    <div className="grid grid-cols-[auto_1fr_auto_auto] items-center gap-3 rounded-xl border border-black/5 bg-white p-3 shadow-sm">
      <div className="flex h-9 w-9 items-center justify-center rounded-full" style={{ background: theme.light }}>
        <span className="text-sm font-semibold" style={{ color: theme.red }}>{r.rank}</span>
      </div>
      <div>
        <div className="font-medium text-black">{r.athlete}</div>
        <div className="text-xs text-gray-500">{r.nation}</div>
      </div>
      <div className="text-sm font-mono text-gray-700">{r.points.toLocaleString()}</div>
      <Button variant="ghost" className="justify-self-end">Profile <ChevronRight className="ml-1 h-4 w-4" /></Button>
    </div>
  );

  return (
    <section id="rankings" className="bg-[--section] py-16" style={{ ['--section' as any]: theme.light }}>
      <div className="mx-auto max-w-7xl px-4">
        <div className="mb-8 flex items-center justify-between">
          <h2 className="text-2xl font-bold md:text-3xl">World Rankings</h2>
          <Button className="rounded-full bg-black text-white hover:bg-black/90"><BarChart3 className="mr-2 h-4 w-4"/> Full Rankings</Button>
        </div>

        <Tabs defaultValue="ms" className="w-full">
          <TabsList className="mb-6 bg-white">
            <TabsTrigger value="ms">Men's Singles</TabsTrigger>
            <TabsTrigger value="ws">Women's Singles</TabsTrigger>
            <TabsTrigger value="md">Men's Doubles</TabsTrigger>
          </TabsList>
          <TabsContent value="ms" className="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            {rankings.ms.map((r) => <Row key={`ms-${r.rank}`} r={r} />)}
          </TabsContent>
          <TabsContent value="ws" className="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            {rankings.ws.map((r) => <Row key={`ws-${r.rank}`} r={r} />)}
          </TabsContent>
          <TabsContent value="md" className="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            {rankings.md.map((r) => <Row key={`md-${r.rank}`} r={r} />)}
          </TabsContent>
        </Tabs>
      </div>
    </section>
  );
}

function Events() {
  return (
    <section id="events" className="bg-white py-16">
      <div className="mx-auto max-w-7xl px-4">
        <div className="mb-8 flex items-center justify-between">
          <h2 className="text-2xl font-bold md:text-3xl">Upcoming Events</h2>
          <div className="flex gap-2">
            <Input placeholder="Filter by city or country" className="w-56" />
            <Button variant="outline" className="rounded-full">This Season</Button>
          </div>
        </div>

        <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
          {events.map((e) => (
            <Card key={e.name} className="rounded-2xl border border-black/5 shadow-sm">
              <CardHeader>
                <CardTitle className="flex items-center justify-between">
                  <span className="max-w-[80%] leading-tight">{e.name}</span>
                  <Badge className="bg-[var(--brand)]" style={{ ['--brand' as any]: theme.red }}>Super 1000</Badge>
                </CardTitle>
              </CardHeader>
              <CardContent className="space-y-2 text-sm text-gray-600">
                <div className="flex items-center gap-2"><CalendarDays className="h-4 w-4" /> {e.date}</div>
                <div className="flex items-center gap-2"><MapPin className="h-4 w-4" /> {e.city}, {e.country}</div>
                <div className="flex items-center gap-2"><Users className="h-4 w-4" /> Venue: {e.venue}</div>
                <Button className="mt-3 w-full rounded-xl bg-black text-white hover:bg-black/90">Event Page</Button>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  );
}

function News() {
  return (
    <section id="news" className="bg-[var(--newsBg)] py-16" style={{ ['--newsBg' as any]: theme.charcoal }}>
      <div className="mx-auto max-w-7xl px-4">
        <div className="mb-8 flex items-center justify-between">
          <h2 className="text-2xl font-bold text-white md:text-3xl">Latest News</h2>
          <Button variant="secondary" className="rounded-full border border-white/20 bg-white/10 text-white hover:bg-white/20">All News</Button>
        </div>

        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
          {news.map((n) => (
            <article key={n.title} className="group overflow-hidden rounded-2xl border border-white/10 bg-white/5 shadow-lg">
              <div className="relative">
                <img src={n.img} alt={n.title} className="h-40 w-full object-cover transition-transform duration-300 group-hover:scale-105"/>
                <Badge className="absolute left-3 top-3 rounded-full bg-white/90 text-black">{n.tag}</Badge>
              </div>
              <div className="p-4">
                <h3 className="mb-2 line-clamp-2 font-semibold text-white">{n.title}</h3>
                <Button variant="ghost" className="text-white">Read More <ChevronRight className="ml-1 h-4 w-4"/></Button>
              </div>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}

function Athletes() {
  return (
    <section id="athletes" className="bg-white py-16">
      <div className="mx-auto max-w-7xl px-4">
        <div className="mb-8 flex items-center justify-between">
          <h2 className="text-2xl font-bold md:text-3xl">Featured Athletes</h2>
          <Button variant="outline" className="rounded-full">All Athletes</Button>
        </div>
        <div className="flex gap-4 overflow-x-auto pb-2">
          {athletes.map((a) => (
            <div key={a.name} className="min-w-[240px] overflow-hidden rounded-2xl border border-black/5 bg-white shadow-sm">
              <img src={a.img} alt={a.name} className="h-40 w-full object-cover" />
              <div className="p-4">
                <div className="font-semibold">{a.name}</div>
                <div className="text-sm text-gray-600">{a.nation}</div>
                <Button variant="ghost" className="mt-2">View Profile <ChevronRight className="ml-1 h-4 w-4" /></Button>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}

function Videos() {
  return (
    <section id="videos" className="bg-[var(--videosBg)] py-16" style={{ ['--videosBg' as any]: theme.light }}>
      <div className="mx-auto max-w-7xl px-4">
        <div className="mb-8 flex items-center justify-between">
          <h2 className="text-2xl font-bold md:text-3xl">Latest Videos</h2>
          <Button className="rounded-full bg-black text-white hover:bg-black/90">Open Video Hub</Button>
        </div>
        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          {videos.map((v) => (
            <div key={v.title} className="group overflow-hidden rounded-2xl border border-black/5 bg-white shadow-sm">
              <div className="relative">
                <img src={v.img} alt={v.title} className="h-44 w-full object-cover transition-transform duration-300 group-hover:scale-105" />
                <div className="absolute inset-0 flex items-center justify-center">
                  <button className="inline-flex items-center gap-2 rounded-full bg-black/70 px-4 py-2 text-white backdrop-blur">
                    <Play className="h-4 w-4"/> Play
                  </button>
                </div>
                <div className="absolute bottom-3 right-3 rounded-full bg-black/80 px-2 py-0.5 text-xs text-white">{v.duration}</div>
              </div>
              <div className="p-4">
                <h3 className="line-clamp-2 font-semibold">{v.title}</h3>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}

function Newsletter() {
  return (
    <section className="bg-[var(--ctaBg)] py-16" style={{ ['--ctaBg' as any]: theme.red }}>
      <div className="mx-auto max-w-7xl px-4">
        <div className="grid items-center gap-6 md:grid-cols-2">
          <div className="text-white">
            <h2 className="text-2xl font-bold md:text-3xl">Get the latest in your inbox</h2>
            <p className="mt-2 text-white/80">Subscribe for weekly highlights, rankings updates, and event alerts.</p>
          </div>
          <form className="flex gap-3">
            <Input type="email" placeholder="you@example.com" className="bg-white"/>
            <Button className="rounded-xl bg-black text-white hover:bg-black/90">Subscribe</Button>
          </form>
        </div>
      </div>
    </section>
  );
}

function Footer() {
  return (
    <footer className="bg-black py-12 text-white">
      <div className="mx-auto grid max-w-7xl gap-8 px-4 md:grid-cols-4">
        <div>
          <Logo />
          <p className="mt-3 text-sm text-white/70">© {new Date().getFullYear()} WorldBadminton. All rights reserved.</p>
        </div>
        <div>
          <h4 className="mb-3 font-semibold">Explore</h4>
          <ul className="space-y-2 text-white/80">
            <li><a href="#news" className="hover:text-white">News</a></li>
            <li><a href="#rankings" className="hover:text-white">Rankings</a></li>
            <li><a href="#events" className="hover:text-white">Events</a></li>
            <li><a href="#videos" className="hover:text-white">Videos</a></li>
          </ul>
        </div>
        <div>
          <h4 className="mb-3 font-semibold">About</h4>
          <ul className="space-y-2 text-white/80">
            <li>Governance</li>
            <li>Anti-Doping</li>
            <li>Partners</li>
            <li>Contact</li>
          </ul>
        </div>
        <div>
          <h4 className="mb-3 font-semibold">Follow</h4>
          <p className="text-white/70">Instagram • YouTube • X • TikTok</p>
        </div>
      </div>
    </footer>
  );
}

export default function BadmintonHome() {
  return (
    <div className="min-h-screen bg-[#0A0A0A] text-black">
      <style>{`:root{ --brand: ${theme.red}; }`}</style>
      <Nav />
      <Hero />
      <Rankings />
      <Events />
      <News />
      <Athletes />
      <Videos />
      <Newsletter />
      <Footer />
    </div>
  );
}
