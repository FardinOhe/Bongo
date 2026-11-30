import { useEffect, useState, type FormEvent } from 'react';
import { AlertCircle, CheckCircle2, Loader2, Mail, MapPin, Phone, Send } from 'lucide-react';
import { destinations, jobs, services } from '../data';
import { siteConfig, whatsappLink } from '../config';
import { SectionHeading, WhatsAppIcon } from './ui';

type Fields = { name: string; email: string; phone: string; destination: string; job: string; service: string; message: string; consent: boolean };
type Errors = Partial<Record<keyof Fields, string>>;
type Status = 'idle' | 'submitting' | 'success' | 'error';

/** Values to pre-fill (from a job or destination click). `n` changes on every click so the same choice re-applies. */
export type Preset = { destination?: string; job?: string; n: number };

const empty: Fields = { name: '', email: '', phone: '', destination: '', job: '', service: '', message: '', consent: false };
const jobLabels = Object.values(jobs).map((j) => j.label);

function validate(f: Fields): Errors {
  const e: Errors = {};
  if (f.name.trim().length < 2) e.name = 'Please enter your full name.';
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(f.email.trim())) e.email = 'Please enter a valid email address.';
  if (!/^\+?[0-9\s-]{8,16}$/.test(f.phone.trim())) e.phone = 'Please enter a valid phone number (e.g. +8801XXXXXXXXX).';
  if (!f.destination) e.destination = 'Please choose a destination.';
  if (!f.service) e.service = 'Please choose a service.';
  if (f.message.trim().length < 10) e.message = 'Please tell us a little more (at least 10 characters).';
  if (!f.consent) e.consent = 'Please confirm we may contact you.';
  return e;
}

function csrfToken() {
  return document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
}

export default function ContactForm({ preset }: { preset: Preset }) {
  const [f, setF] = useState<Fields>(empty);
  const [errors, setErrors] = useState<Errors>({});
  const [status, setStatus] = useState<Status>('idle');
  const [serverMsg, setServerMsg] = useState('');

  useEffect(() => {
    if (!preset.n) return;
    setStatus((s) => (s === 'success' ? 'idle' : s));
    setF((p) => ({
      ...p,
      ...(preset.destination ? { destination: preset.destination } : {}),
      ...(preset.job ? { job: preset.job, service: p.service || 'Work Abroad' } : {}),
    }));
  }, [preset]);

  const set = <K extends keyof Fields>(k: K, v: Fields[K]) => {
    setF((p) => ({ ...p, [k]: v }));
    if (errors[k]) setErrors((e) => ({ ...e, [k]: undefined }));
  };

  async function onSubmit(ev: FormEvent) {
    ev.preventDefault();
    const e = validate(f);
    setErrors(e);
    if (Object.keys(e).length) {
      document.getElementById(`f-${Object.keys(e)[0]}`)?.focus();
      return;
    }
    setStatus('submitting');
    setServerMsg('');
    try {
      const res = await fetch('/enquiries', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify(f),
      });
      if (res.status === 422) {
        const data = await res.json();
        const se: Errors = {};
        Object.entries(data.errors ?? {}).forEach(([k, v]) => (se[k as keyof Fields] = (v as string[])[0]));
        setErrors(se);
        setStatus('idle');
        return;
      }
      if (!res.ok) throw new Error(`Server responded ${res.status}`);
      const data = await res.json();
      setServerMsg(data.message ?? 'Thank you! Your enquiry has been received.');
      setStatus('success');
      setF(empty);
    } catch {
      setStatus('error');
    }
  }

  const err = (k: keyof Fields) =>
    errors[k] ? (
      <p id={`e-${k}`} className="mt-1.5 flex items-center gap-1 text-xs font-medium text-red-600">
        <AlertCircle className="h-3.5 w-3.5" /> {errors[k]}
      </p>
    ) : null;
  const aria = (k: keyof Fields) => ({ id: `f-${k}`, 'aria-invalid': !!errors[k], 'aria-describedby': errors[k] ? `e-${k}` : undefined });
  const ring = (k: keyof Fields) => (errors[k] ? '!border-red-400 focus:!ring-red-200' : '');

  return (
    <section id="contact" aria-labelledby="contact-title" className="bg-gradient-to-b from-white to-sky-soft py-16 sm:py-20">
      <div className="container-x">
        <SectionHeading id="contact-title" title="Apply / Contact Us" subtitle="Tell us about your plans — a counsellor will get back to you." />
        <div className="grid gap-8 lg:grid-cols-[.8fr_1.2fr]">
          <aside className="reveal rounded-3xl bg-navy p-8 text-white shadow-lift">
            <h3 className="text-xl font-bold">Talk to a counsellor</h3>
            <p className="mt-2 text-sm text-white/75">Prefer a quick chat? Reach us directly — we usually respond during office hours.</p>
            <ul className="mt-6 space-y-4 text-sm">
              <li>
                <a href={`tel:${siteConfig.phoneTel}`} className="flex items-center gap-3 hover:text-gold">
                  <span className="grid h-10 w-10 place-items-center rounded-full bg-gold text-navy"><Phone className="h-5 w-5" /></span>
                  <span>
                    <span className="block text-xs text-white/60">Call us</span>
                    {siteConfig.phoneDisplay}
                  </span>
                </a>
              </li>
              <li>
                <a href={whatsappLink()} target="_blank" rel="noopener noreferrer" className="flex items-center gap-3 hover:text-gold">
                  <span className="grid h-10 w-10 place-items-center rounded-full bg-[#25D366]"><WhatsAppIcon className="h-5 w-5" /></span>
                  <span>
                    <span className="block text-xs text-white/60">WhatsApp</span>
                    {siteConfig.phoneDisplay}
                  </span>
                </a>
              </li>
              <li>
                <a href={`mailto:${siteConfig.email}`} className="flex items-center gap-3 hover:text-gold">
                  <span className="grid h-10 w-10 place-items-center rounded-full bg-white/10"><Mail className="h-5 w-5" /></span>
                  {siteConfig.email}
                </a>
              </li>
              <li>
                <a
                  href={`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${siteConfig.brand}, ${siteConfig.address}`)}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-3 hover:text-gold"
                >
                  <span className="grid h-10 w-10 place-items-center rounded-full bg-white/10"><MapPin className="h-5 w-5" /></span>
                  <span>
                    <span className="block text-xs text-white/60">Office</span>
                    {siteConfig.address}
                  </span>
                </a>
              </li>
            </ul>
            <div className="mt-8 h-px bg-gradient-to-r from-gold to-transparent" />
            <p className="mt-4 text-xs text-white/60">Your details are used only to respond to your enquiry.</p>
          </aside>

          <form noValidate onSubmit={onSubmit} className="reveal rounded-3xl bg-white p-6 shadow-card sm:p-8" aria-busy={status === 'submitting'}>
            {status === 'success' ? (
              <div role="status" className="flex flex-col items-center py-10 text-center">
                <CheckCircle2 className="h-14 w-14 text-emerald-500" />
                <h3 className="mt-4 text-2xl font-bold text-navy">Enquiry received</h3>
                <p className="mt-2 max-w-sm text-navy/70">{serverMsg}</p>
                <button type="button" onClick={() => setStatus('idle')} className="btn-outline mt-6">
                  Send another enquiry
                </button>
              </div>
            ) : (
              <>
                <div className="grid gap-5 sm:grid-cols-2">
                  <div>
                    <label htmlFor="f-name" className="mb-1.5 block text-sm font-semibold">Full name *</label>
                    <input {...aria('name')} className={`field ${ring('name')}`} autoComplete="name" value={f.name} onChange={(e) => set('name', e.target.value)} placeholder="Your full name" />
                    {err('name')}
                  </div>
                  <div>
                    <label htmlFor="f-email" className="mb-1.5 block text-sm font-semibold">Email *</label>
                    <input {...aria('email')} type="email" className={`field ${ring('email')}`} autoComplete="email" value={f.email} onChange={(e) => set('email', e.target.value)} placeholder="you@example.com" />
                    {err('email')}
                  </div>
                  <div>
                    <label htmlFor="f-phone" className="mb-1.5 block text-sm font-semibold">Phone / WhatsApp *</label>
                    <input {...aria('phone')} type="tel" className={`field ${ring('phone')}`} autoComplete="tel" value={f.phone} onChange={(e) => set('phone', e.target.value)} placeholder="+8801XXXXXXXXX" />
                    {err('phone')}
                  </div>
                  <div>
                    <label htmlFor="f-destination" className="mb-1.5 block text-sm font-semibold">Preferred destination *</label>
                    <select {...aria('destination')} className={`field ${ring('destination')}`} value={f.destination} onChange={(e) => set('destination', e.target.value)}>
                      <option value="">Select a country</option>
                      {destinations.map((d) => <option key={d.id} value={d.name}>{d.name}</option>)}
                      <option value="Not sure yet">Not sure yet</option>
                    </select>
                    {err('destination')}
                  </div>
                  <div>
                    <label htmlFor="f-job" className="mb-1.5 block text-sm font-semibold">Preferred job <span className="font-normal text-navy/50">(optional)</span></label>
                    <select {...aria('job')} className={`field ${ring('job')}`} value={f.job} onChange={(e) => set('job', e.target.value)}>
                      <option value="">Any / not sure</option>
                      {jobLabels.map((j) => <option key={j} value={j}>{j}</option>)}
                      <option value="Other">Other</option>
                    </select>
                    {err('job')}
                  </div>
                  <div>
                    <label htmlFor="f-service" className="mb-1.5 block text-sm font-semibold">Service needed *</label>
                    <select {...aria('service')} className={`field ${ring('service')}`} value={f.service} onChange={(e) => set('service', e.target.value)}>
                      <option value="">Select a service</option>
                      {services.map((s) => <option key={s.id} value={s.title}>{s.title}</option>)}
                    </select>
                    {err('service')}
                  </div>
                  <div className="sm:col-span-2">
                    <label htmlFor="f-message" className="mb-1.5 block text-sm font-semibold">Message *</label>
                    <textarea {...aria('message')} rows={4} className={`field resize-y ${ring('message')}`} value={f.message} onChange={(e) => set('message', e.target.value)} placeholder="Your work experience, skills and the job you are looking for…" />
                    {err('message')}
                  </div>
                  <div className="sm:col-span-2">
                    <label className="flex items-start gap-3 text-sm text-navy/80">
                      <input {...aria('consent')} type="checkbox" className="mt-0.5 h-5 w-5 rounded border-navy/30 accent-navy" checked={f.consent} onChange={(e) => set('consent', e.target.checked)} />
                      I agree that {siteConfig.brand} may contact me about my enquiry.
                    </label>
                    {err('consent')}
                  </div>
                </div>

                {status === 'error' && (
                  <div role="alert" className="mt-5 flex items-start gap-3 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                    <AlertCircle className="mt-0.5 h-5 w-5 shrink-0" />
                    <span>
                      Sorry, we couldn’t send your enquiry right now. Please try again, or{' '}
                      <a className="font-semibold underline" href={whatsappLink(`Hi, I'm ${f.name}. ${f.message}`)} target="_blank" rel="noopener noreferrer">message us on WhatsApp</a>.
                    </span>
                  </div>
                )}

                <button type="submit" disabled={status === 'submitting'} className="btn-primary mt-6 w-full py-3.5 text-base disabled:cursor-wait disabled:opacity-70 sm:w-auto">
                  {status === 'submitting' ? <><Loader2 className="h-5 w-5 animate-spin" /> Sending…</> : <>Submit Enquiry <Send className="h-4 w-4" /></>}
                </button>
              </>
            )}
          </form>
        </div>
      </div>
    </section>
  );
}
