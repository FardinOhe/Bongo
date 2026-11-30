import {
  Briefcase, Building2, Car, ChefHat, Cog, Compass, Drill, Factory, FileCheck2, Flame, Hammer,
  Handshake, HardHat, Leaf, Package, PaintRoller, Paintbrush, Plane, Plug, Scissors, Ship, Shirt,
  ShoppingCart, SprayCan, Sprout, Stethoscope, Tractor, Truck, UserCheck, Utensils, Warehouse,
  Wrench, Zap, type LucideIcon,
} from 'lucide-react';

/*
 * Website content.
 *
 * Countries, job sectors and services come from the MySQL database (tables `countries`,
 * `job_sectors`, `country_job_sector`, `services`) — Laravel puts them on the page as
 * window.__SITE_DATA__. If that is missing (database not migrated yet), the built-in
 * FALLBACK below is used, so the site never breaks.
 */

/* ---------- Raw content shape (same as App\Support\SiteContent) ---------- */
type RawJobSector = { id: string; label: string; icon: string };
type RawCountry = {
  id: string;
  name: string;
  flag: string;
  imageId: string;
  alt: string;
  blurb: string;
  jobs: string[];
  facts: { capital: string; currency: string; language: string; bloc: string; visa: string };
  hero: { city: string; image: string; alt: string } | null;
};
type RawService = { id: string; title: string; text: string; icon: string; details: string[] };
type SiteData = { jobSectors: RawJobSector[]; countries: RawCountry[]; services: RawService[] };

declare global {
  interface Window {
    __SITE_DATA__?: SiteData;
  }
}

/** Icons that can be chosen in the admin panel (keep in sync with App\Support\Icons::ALLOWED). */
const ICONS: Record<string, LucideIcon> = {
  Briefcase, Building2, Car, ChefHat, Cog, Compass, Drill, Factory, FileCheck2, Flame, Hammer,
  Handshake, HardHat, Leaf, Package, PaintRoller, Paintbrush, Plane, Plug, Scissors, Ship, Shirt,
  ShoppingCart, SprayCan, Sprout, Stethoscope, Tractor, Truck, UserCheck, Utensils, Warehouse,
  Wrench, Zap,
};
const icon = (name: string): LucideIcon => ICONS[name] ?? Briefcase;

/* ---------- Built-in fallback (mirrors the database seeders) ---------- */
const FALLBACK: SiteData = {
  jobSectors: [
    { id: 'warehouse', label: 'Warehouse', icon: 'Warehouse' },
    { id: 'cleaning', label: 'Cleaning', icon: 'SprayCan' },
    { id: 'production', label: 'Production Line', icon: 'Factory' },
    { id: 'welding', label: 'Welding', icon: 'Flame' },
    { id: 'construction', label: 'Construction', icon: 'HardHat' },
    { id: 'driving', label: 'Driving', icon: 'Truck' },
    { id: 'carpentry', label: 'Carpentry', icon: 'Hammer' },
    { id: 'electrical', label: 'Electrical', icon: 'Zap' },
    { id: 'steel', label: 'Steel Structures', icon: 'Building2' },
    { id: 'manufacturing', label: 'Manufacturing', icon: 'Cog' },
    { id: 'services', label: 'Services', icon: 'Handshake' },
  ],
  countries: [
    {
      id: 'poland', name: 'Poland', flag: 'pl',
      imageId: 'photo-1519197924294-4ba991a11128',
      alt: 'Warsaw city skyline at night with the Palace of Culture and Science, Poland',
      blurb: 'Our widest range of job sectors — from warehouse and production work to skilled trades.',
      jobs: ['warehouse', 'cleaning', 'production', 'welding', 'construction', 'driving', 'carpentry', 'electrical', 'steel'],
      facts: { capital: 'Warsaw', currency: 'Polish złoty (PLN)', language: 'Polish', bloc: 'EU & Schengen member', visa: 'Work permit + national (D) work visa' },
      hero: { city: 'Warsaw', image: 'photo-1783444329030-fb0afdb10051', alt: 'Warsaw skyline glowing in golden sunset light' },
    },
    {
      id: 'serbia', name: 'Serbia', flag: 'rs',
      imageId: 'photo-1727105538592-3074729d8abc',
      alt: 'Belgrade riverfront and old town in Serbia at golden hour',
      blurb: 'Work opportunities in construction and warehouse roles.',
      jobs: ['construction', 'warehouse'],
      facts: { capital: 'Belgrade', currency: 'Serbian dinar (RSD)', language: 'Serbian', bloc: 'Not in EU or Schengen (EU candidate)', visa: 'Work & residence permit + long-stay (D) visa' },
      hero: { city: 'Belgrade', image: 'photo-1727105538592-3074729d8abc', alt: 'Belgrade riverfront and old town at golden hour' },
    },
    {
      id: 'ukraine', name: 'Ukraine', flag: 'ua',
      imageId: 'photo-1675681298332-d426a016c6d2',
      alt: 'Historic domes and towers of Lviv, Ukraine, at sunset',
      blurb: 'Opportunities across warehouse, production, trade and driving roles.',
      jobs: ['warehouse', 'cleaning', 'production', 'welding', 'construction', 'driving'],
      facts: { capital: 'Kyiv', currency: 'Ukrainian hryvnia (UAH)', language: 'Ukrainian', bloc: 'Not in EU or Schengen (EU candidate)', visa: 'Work permit + type D visa' },
      hero: { city: 'Lviv', image: 'photo-1675681298332-d426a016c6d2', alt: 'Historic domes of Lviv old town at sunset' },
    },
    {
      id: 'lithuania', name: 'Lithuania', flag: 'lt',
      imageId: 'photo-1549891472-991e6bc75d1e',
      alt: 'Hot-air balloon over the old town of Vilnius, Lithuania',
      blurb: 'Roles in construction, manufacturing, warehouse, cleaning and services.',
      jobs: ['construction', 'manufacturing', 'warehouse', 'cleaning', 'services'],
      facts: { capital: 'Vilnius', currency: 'Euro (EUR)', language: 'Lithuanian', bloc: 'EU & Schengen member', visa: 'Work permit + national (D) visa' },
      hero: { city: 'Vilnius', image: 'photo-1660562278746-72e961bb9644', alt: 'Rooftops and church towers of Vilnius old town' },
    },
    {
      id: 'moldova', name: 'Moldova', flag: 'md',
      imageId: 'photo-1629045951640-fb182dba0a33',
      alt: 'Nativity Cathedral in Chișinău, Moldova, framed by trees',
      blurb: 'A growing destination in Eastern Europe. Contact us for the latest job openings.',
      jobs: [],
      facts: { capital: 'Chișinău', currency: 'Moldovan leu (MDL)', language: 'Romanian', bloc: 'Not in EU or Schengen (EU candidate)', visa: 'Right to work + residence permit + long-stay (D) visa' },
      hero: { city: 'Chișinău', image: 'photo-1629045951640-fb182dba0a33', alt: 'Nativity Cathedral in Chișinău under a blue sky' },
    },
  ],
  services: [
    { id: 'work', title: 'Work Abroad', text: 'Explore legal work opportunities in Europe.', icon: 'Briefcase', details: ['Guidance on legal work-permit routes', 'Matching your skills to destinations', 'Employer documentation checklist', 'Relocation orientation'] },
    { id: 'visa', title: 'Visa Assistance', text: 'Professional guidance for your visa application.', icon: 'FileCheck2', details: ['Document checklist & review', 'Application form guidance', 'Embassy appointment preparation', 'Visa interview practice'] },
    { id: 'cv', title: 'CV & Interview Prep', text: 'Present your skills with confidence to European employers.', icon: 'UserCheck', details: ['Europe-style CV formatting', 'Cover letter guidance', 'Job interview practice', 'Document translation guidance'] },
    { id: 'career', title: 'Career Guidance', text: 'Get expert advice for your global career.', icon: 'Compass', details: ['One-to-one counselling', 'Choosing the right country & sector', 'Budget & timeline planning', 'Language preparation advice'] },
  ],
};

const site: SiteData =
  typeof window !== 'undefined' && window.__SITE_DATA__?.countries?.length ? window.__SITE_DATA__ : FALLBACK;

/** true when the content came from the database */
export const contentFromDatabase = site !== FALLBACK;

/* ---------- Navigation (static) ---------- */
export type NavItem = { label: string; href: string };

export const navItems: NavItem[] = [
  { label: 'Home', href: '#home' },
  { label: 'About Us', href: '#about' },
  { label: 'Destinations', href: '#destinations' },
  { label: 'Our Services', href: '#services' },
  { label: 'Jobs', href: '#jobs' },
  { label: 'Process', href: '#process' },
  { label: 'Contact', href: '#contact' },
];

/* ---------- Services ---------- */
export type Service = { id: string; title: string; text: string; icon: LucideIcon; details: string[] };

export const services: Service[] = site.services.map((s) => ({ ...s, icon: icon(s.icon) }));

/* ---------- Job sectors ---------- */
/** Flag codes drawn by <Flag>; other codes show a neutral flag. */
export type FlagCode = string;
export type JobId = string;

export const jobs: Record<JobId, { label: string; icon: LucideIcon }> = Object.fromEntries(
  site.jobSectors.map((j) => [j.id, { label: j.label, icon: icon(j.icon) }]),
);

/* ---------- Destinations ---------- */
export type Destination = {
  id: string;
  name: string;
  flag: FlagCode;
  /** Unsplash photo id, or a local path under /public starting with "/" */
  imageId: string;
  alt: string;
  blurb: string;
  /** Job sectors available in this country (empty = ask us for current openings) */
  jobs: JobId[];
  facts: { capital: string; currency: string; language: string; bloc: string; visa: string };
};

export const destinations: Destination[] = site.countries.map((c) => ({
  id: c.id,
  name: c.name,
  flag: c.flag,
  imageId: c.imageId,
  alt: c.alt,
  blurb: c.blurb,
  jobs: c.jobs.filter((id) => id in jobs),
  facts: c.facts,
}));

/** Every job sector, with the countries that offer it. */
export const jobSectors = Object.keys(jobs).map((id) => ({
  id,
  ...jobs[id],
  countries: destinations.filter((d) => d.jobs.includes(id)),
}));

/* ---------- Hero slideshow (one city per country that has a hero image) ---------- */
export const heroSlides = site.countries
  .filter((c) => c.hero?.image)
  .map((c) => ({ id: c.hero!.image, city: c.hero!.city, country: c.name, alt: c.hero!.alt }));

/* ---------- Static copy ---------- */
export const processSteps = [
  { title: 'Submit Your', title2: 'Application' },
  { title: 'Document', title2: 'Review' },
  { title: 'Interview', title2: '(if required)' },
  { title: 'Get Your Visa', title2: '& Fly Abroad' },
];

export const reasons = ['Trusted & Professional Support', 'High Success Rate', 'End-to-End Guidance', 'Transparent Process'];

export const IMAGES = {
  heroCity: heroSlides[0]?.id ?? 'photo-1783444329030-fb0afdb10051',
  whyCity: 'photo-1519677100203-a0e668c92439',
};
