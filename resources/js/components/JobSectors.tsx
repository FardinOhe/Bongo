import { useState } from 'react';
import { ArrowRight } from 'lucide-react';
import { destinations, jobSectors } from '../data';
import { Flag } from './ui';

type Props = { onPick: (job: string, country?: string) => void };

export default function JobSectors({ onPick }: Props) {
  const [country, setCountry] = useState<string>('all');

  const visible = country === 'all' ? jobSectors : jobSectors.filter((j) => j.countries.some((c) => c.id === country));
  const selected = destinations.find((d) => d.id === country);

  return (
    <section id="jobs" aria-labelledby="jobs-title" className="relative overflow-hidden bg-navy py-16 text-white sm:py-24">
      {/* decorative glow */}
      <span className="pointer-events-none absolute -left-32 top-0 h-96 w-96 rounded-full bg-royal/40 blur-3xl" />
      <span className="pointer-events-none absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-gold/15 blur-3xl" />

      <div className="container-x relative">
        <div className="reveal mx-auto mb-10 max-w-2xl text-center">
          <div className="flex items-center justify-center gap-4 sm:gap-6">
            <span className="h-0.5 w-10 rounded bg-gradient-to-r from-transparent to-gold sm:w-28" />
            <h2 id="jobs-title" className="text-3xl font-extrabold tracking-tight sm:text-4xl">Job Sectors</h2>
            <span className="h-0.5 w-10 rounded bg-gradient-to-l from-transparent to-gold sm:w-28" />
          </div>
          <p className="mt-3 text-white/70">Explore work opportunities by sector and country</p>
        </div>

        {/* Country filter */}
        <div className="reveal mb-10 flex flex-wrap justify-center gap-2" role="tablist" aria-label="Filter jobs by country">
          {[{ id: 'all', name: 'All countries' }, ...destinations].map((d) => {
            const on = country === d.id;
            return (
              <button
                key={d.id}
                role="tab"
                aria-selected={on}
                onClick={() => setCountry(d.id)}
                className={`inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition-all duration-300 ${
                  on ? 'border-gold bg-gold text-navy shadow-[0_10px_30px_-10px_rgba(244,169,0,0.7)]' : 'border-white/20 bg-white/5 text-white/80 hover:border-white/50 hover:text-white'
                }`}
              >
                {'flag' in d && <Flag code={d.flag} className="h-5 w-5" />}
                {d.name}
              </button>
            );
          })}
        </div>

        {visible.length === 0 && selected && (
          <div className="rise-in mx-auto flex max-w-lg flex-col items-center rounded-3xl border border-white/15 bg-white/[0.06] p-8 text-center backdrop-blur">
            <Flag code={selected.flag} className="h-12 w-12" />
            <p className="mt-4 text-lg font-bold">New openings in {selected.name}</p>
            <p className="mt-1 text-sm text-white/70">Job sectors are updated regularly. Contact us for the current openings.</p>
            <button
              onClick={() => onPick('', selected.name)}
              className="mt-5 inline-flex items-center gap-2 rounded-full bg-gold px-6 py-3 text-sm font-bold text-navy transition hover:-translate-y-0.5"
            >
              Ask about {selected.name} <ArrowRight className="h-4 w-4" />
            </button>
          </div>
        )}

        <ul className="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
          {visible.map((j, i) => {
            const Icon = j.icon;
            return (
              <li key={`${country}-${j.id}`} className="rise-in" style={{ animationDelay: `${i * 50}ms` }}>
                <button
                  onClick={() => onPick(j.label, selected?.name)}
                  className="group relative flex h-full w-full flex-col items-start overflow-hidden rounded-3xl border border-white/10 bg-white/[0.06] p-5 text-left backdrop-blur transition-all duration-300 hover:-translate-y-1.5 hover:border-gold/50 hover:bg-white/[0.1] sm:p-6"
                  aria-label={`Apply for ${j.label} jobs${selected ? ` in ${selected.name}` : ''}`}
                >
                  <span className="pointer-events-none absolute -right-10 -top-10 h-28 w-28 rounded-full bg-gold/0 blur-2xl transition-colors duration-500 group-hover:bg-gold/25" />
                  <span className="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-gold to-[#E39A00] text-navy shadow-lg transition-transform duration-300 group-hover:rotate-[-8deg] group-hover:scale-110">
                    <Icon className="h-6 w-6" strokeWidth={2} />
                  </span>
                  <span className="mt-4 text-base font-bold sm:text-lg">{j.label}</span>
                  <span className="mt-3 flex items-center gap-2">
                    <span className="flex -space-x-1.5">
                      {j.countries.map((c) => (
                        <Flag key={c.id} code={c.flag} className="h-5 w-5" />
                      ))}
                    </span>
                    <span className="text-xs text-white/60">
                      {j.countries.length === 1 ? j.countries[0].name : `${j.countries.length} countries`}
                    </span>
                  </span>
                  <span className="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-gold opacity-80 transition group-hover:opacity-100">
                    Apply <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-1" />
                  </span>
                </button>
              </li>
            );
          })}
        </ul>
      </div>
    </section>
  );
}
