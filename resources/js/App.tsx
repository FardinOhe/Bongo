import { useCallback, useState } from 'react';
import { ArrowRight, Banknote, CheckCircle2, FileCheck2, Info, Landmark, Languages, PlayCircle, ShieldCheck } from 'lucide-react';
import Header from './components/Header';
import Hero from './components/Hero';
import Services from './components/Services';
import JobSectors from './components/JobSectors';
import Destinations from './components/Destinations';
import Process from './components/Process';
import WhyChooseUs from './components/WhyChooseUs';
import ContactForm, { type Preset } from './components/ContactForm';
import Footer from './components/Footer';
import { Flag, Modal, SmartImage, WhatsAppIcon, useReveal } from './components/ui';
import { jobs, type Destination, type Service } from './data';
import { img, siteConfig, whatsappLink } from './config';

type Dialog = { kind: 'destination'; d: Destination } | { kind: 'service'; s: Service } | { kind: 'video' } | null;

export default function App() {
  useReveal();
  const [dialog, setDialog] = useState<Dialog>(null);
  const [preset, setPreset] = useState<Preset>({ n: 0 });
  const close = useCallback(() => setDialog(null), []);

  /** Close any dialog, pre-fill the form and scroll to it. */
  const enquire = (destination?: string, job?: string) => {
    setPreset((p) => ({ destination, job, n: p.n + 1 }));
    setDialog(null);
    requestAnimationFrame(() => document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' }));
  };

  return (
    <>
      <a href="#main" className="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[70] focus:rounded-full focus:bg-gold focus:px-4 focus:py-2 focus:font-semibold">
        Skip to content
      </a>
      <Header onSelectDestination={(d) => setDialog({ kind: 'destination', d })} />
      <main id="main">
        <Hero onWatchVideo={() => setDialog({ kind: 'video' })} />
        <Services onOpen={(s) => setDialog({ kind: 'service', s })} />
        <Destinations onOpen={(d) => setDialog({ kind: 'destination', d })} />
        <JobSectors onPick={(job, country) => enquire(country, job)} />
        <Process />
        <WhyChooseUs />
        <ContactForm preset={preset} />
      </main>
      <Footer />

      {/* Floating WhatsApp */}
      <a href={whatsappLink()} target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"
        className="fixed bottom-5 right-5 z-40 grid h-14 w-14 place-items-center rounded-full bg-[#25D366] text-white shadow-lift transition hover:scale-110 sm:hidden">
        <WhatsAppIcon className="h-7 w-7" />
      </a>

      {/* ---------- Destination details ---------- */}
      <Modal open={dialog?.kind === 'destination'} onClose={close} title={dialog?.kind === 'destination' ? dialog.d.name : ''}>
        {dialog?.kind === 'destination' && (() => {
          const d = dialog.d;
          const facts = [
            { icon: Landmark, label: 'Capital', value: d.facts.capital },
            { icon: Banknote, label: 'Currency', value: d.facts.currency },
            { icon: Languages, label: 'Language', value: d.facts.language },
            { icon: ShieldCheck, label: 'EU / Schengen', value: d.facts.bloc },
          ];
          return (
            <>
              <div className="relative">
                <SmartImage wrapperClassName="aspect-[16/7]" src={img(d.imageId, 900, 394)} alt={d.alt} className="h-full w-full object-cover" />
                <span className="absolute inset-0 bg-gradient-to-t from-navy-900/80 via-transparent to-transparent" />
                <div className="absolute bottom-4 left-6 flex items-center gap-3 text-white">
                  <Flag code={d.flag} className="h-10 w-10" />
                  <h2 className="text-2xl font-extrabold sm:text-3xl">Work in {d.name}</h2>
                </div>
              </div>
              <div className="p-6 sm:p-8">
                <p className="text-navy/75">{d.blurb}</p>

                {/* Job sectors */}
                <h3 className="mt-6 text-xs font-bold uppercase tracking-widest text-royal">Available job sectors</h3>
                {d.jobs.length ? (
                  <ul className="mt-3 flex flex-wrap gap-2">
                    {d.jobs.map((id) => {
                      const J = jobs[id];
                      return (
                        <li key={id}>
                          <button
                            onClick={() => enquire(d.name, J.label)}
                            className="inline-flex items-center gap-2 rounded-full border border-navy/10 bg-sky-soft px-3.5 py-2 text-sm font-semibold text-navy transition hover:-translate-y-0.5 hover:border-gold hover:bg-gold/15"
                            aria-label={`Apply for ${J.label} in ${d.name}`}
                          >
                            <J.icon className="h-4 w-4 text-royal" /> {J.label}
                          </button>
                        </li>
                      );
                    })}
                  </ul>
                ) : (
                  <p className="mt-3 rounded-xl bg-sky-soft px-4 py-3 text-sm font-medium text-navy">
                    Job sectors are updated regularly — contact us for the current openings in {d.name}.
                  </p>
                )}

                {/* Key facts */}
                <h3 className="mt-6 text-xs font-bold uppercase tracking-widest text-royal">Key information</h3>
                <dl className="mt-3 grid gap-3 sm:grid-cols-2">
                  {facts.map(({ icon: Icon, label, value }) => (
                    <div key={label} className="flex items-start gap-3 rounded-xl border border-navy/10 p-3">
                      <Icon className="mt-0.5 h-5 w-5 shrink-0 text-gold" />
                      <div>
                        <dt className="text-xs font-semibold text-navy/55">{label}</dt>
                        <dd className="text-sm font-bold text-navy">{value}</dd>
                      </div>
                    </div>
                  ))}
                  <div className="flex items-start gap-3 rounded-xl border border-gold/40 bg-gold/10 p-3 sm:col-span-2">
                    <FileCheck2 className="mt-0.5 h-5 w-5 shrink-0 text-gold" />
                    <div>
                      <dt className="text-xs font-semibold text-navy/55">Usual visa route</dt>
                      <dd className="text-sm font-bold text-navy">{d.facts.visa}</dd>
                    </div>
                  </div>
                </dl>

                <p className="mt-4 flex items-start gap-2 text-xs text-navy/55">
                  <Info className="mt-0.5 h-3.5 w-3.5 shrink-0" /> Immigration rules change often. We confirm the current requirements for your case during consultation.
                </p>
                <div className="mt-6 flex flex-wrap gap-3">
                  <button onClick={() => enquire(d.name)} className="btn-primary">Apply for {d.name} <ArrowRight className="h-4 w-4" /></button>
                  <a href={whatsappLink(`Hello, I'm interested in working in ${d.name}.`)} target="_blank" rel="noopener noreferrer" className="btn-outline"><WhatsAppIcon className="h-4 w-4 text-[#25D366]" /> Ask on WhatsApp</a>
                </div>
              </div>
            </>
          );
        })()}
      </Modal>

      {/* ---------- Service details ---------- */}
      <Modal open={dialog?.kind === 'service'} onClose={close} title={dialog?.kind === 'service' ? dialog.s.title : ''}>
        {dialog?.kind === 'service' && (() => {
          const Icon = dialog.s.icon;
          return (
            <div className="p-7 sm:p-9">
              <span className="grid h-16 w-16 place-items-center rounded-2xl bg-navy text-gold"><Icon className="h-8 w-8" /></span>
              <h2 className="mt-5 text-2xl font-extrabold text-navy">{dialog.s.title}</h2>
              <p className="mt-2 text-navy/75">{dialog.s.text}</p>
              <h3 className="mt-6 text-sm font-bold uppercase tracking-widest text-royal">What we help with</h3>
              <ul className="mt-3 grid gap-2.5 sm:grid-cols-2">
                {dialog.s.details.map((d) => (
                  <li key={d} className="flex items-center gap-2.5 rounded-xl bg-sky-soft px-3 py-2.5 text-sm font-medium text-navy"><CheckCircle2 className="h-4 w-4 shrink-0 text-royal" /> {d}</li>
                ))}
              </ul>
              <button onClick={() => enquire()} className="btn-primary mt-7">Get started <ArrowRight className="h-4 w-4" /></button>
            </div>
          );
        })()}
      </Modal>

      {/* ---------- Video ---------- */}
      <Modal open={dialog?.kind === 'video'} onClose={close} title="Watch our introduction video">
        {siteConfig.introVideoUrl ? (
          <div className="aspect-video bg-black">
            <iframe className="h-full w-full" src={siteConfig.introVideoUrl} title={`${siteConfig.brand} introduction`} allow="accelerometer; autoplay; encrypted-media; picture-in-picture" allowFullScreen />
          </div>
        ) : (
          <div className="flex flex-col items-center p-10 text-center">
            <PlayCircle className="h-16 w-16 text-royal" />
            <h2 className="mt-4 text-2xl font-extrabold text-navy">Our video is coming soon</h2>
            <p className="mt-2 max-w-sm text-navy/70">Meanwhile, talk to us directly and we’ll walk you through your options.</p>
            <button onClick={() => enquire()} className="btn-primary mt-6">Contact Us <ArrowRight className="h-4 w-4" /></button>
          </div>
        )}
      </Modal>
    </>
  );
}
