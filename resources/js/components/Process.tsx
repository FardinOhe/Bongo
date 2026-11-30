import { ChevronRight, FileSearch, FileText, PlaneTakeoff, Users } from 'lucide-react';
import { processSteps } from '../data';
import { SectionHeading } from './ui';

const icons = [FileText, FileSearch, Users, PlaneTakeoff];

export default function Process() {
  return (
    <section id="process" aria-labelledby="process-title" className="bg-white py-16 sm:py-20">
      <div className="container-x">
        <SectionHeading id="process-title" title="Application Process" subtitle="A simple and transparent process" />
        <ol className="relative mx-auto grid max-w-md gap-0 lg:max-w-none lg:grid-cols-4 lg:gap-6">
          {/* vertical timeline line (mobile/tablet) */}
          <span className="absolute bottom-8 left-[23px] top-8 w-0.5 bg-gradient-to-b from-gold via-royal/40 to-gold lg:hidden" aria-hidden="true" />
          {processSteps.map((s, i) => {
            const Icon = icons[i];
            return (
              <li key={i} className="reveal relative flex gap-5 pb-10 last:pb-0 lg:flex-col lg:items-start lg:pb-0" style={{ transitionDelay: `${i * 90}ms` }}>
                <div className="flex items-center gap-4 lg:w-full">
                  <span className="relative z-10 grid h-12 w-12 shrink-0 place-items-center rounded-full bg-navy text-lg font-bold text-white ring-4 ring-sky-soft">
                    {i + 1}
                  </span>
                  <span className="hidden h-14 w-14 shrink-0 place-items-center rounded-2xl bg-sky-soft text-royal lg:grid">
                    <Icon className="h-7 w-7" strokeWidth={1.8} />
                  </span>
                  {i < processSteps.length - 1 && (
                    <span className="hidden flex-1 items-center lg:flex" aria-hidden="true">
                      <span className="h-px flex-1 border-t-2 border-dashed border-royal/25" />
                      <ChevronRight className="-ml-1 h-5 w-5 text-gold" />
                    </span>
                  )}
                </div>
                <div className="flex items-center gap-4 pt-1 lg:pl-1 lg:pt-5">
                  <span className="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-sky-soft text-royal lg:hidden">
                    <Icon className="h-6 w-6" strokeWidth={1.8} />
                  </span>
                  <h3 className="text-base font-bold leading-snug text-navy sm:text-lg">
                    {s.title}
                    <span className="block font-semibold text-navy/70">{s.title2}</span>
                  </h3>
                </div>
              </li>
            );
          })}
        </ol>
      </div>
    </section>
  );
}
