<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Bongo Overseas | Work in Europe from Bangladesh</title>
    <meta
      name="description"
      content="Bongo Overseas – your global career partner in Badda, Dhaka. Expert guidance for working in Poland, Serbia, Ukraine, Lithuania and Moldova — warehouse, construction, production, welding, driving, cleaning and more — with work-permit and visa assistance."
    />
    <meta name="theme-color" content="#06265B" />
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('images/bongo-overseas-logo-256.png') }}" />
    <link rel="canonical" href="{{ url('/') }}" />

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Bongo Overseas" />
    <meta property="og:title" content="Bongo Overseas | Your Global Career Partner" />
    <meta property="og:description" content="Work in Poland, Serbia, Ukraine, Lithuania and Moldova with expert guidance from Bongo Overseas." />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:image" content="https://images.unsplash.com/photo-1783444329030-fb0afdb10051?auto=format&fit=crop&w=1200&h=630&q=75" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Bongo Overseas | Your Global Career Partner" />
    <meta name="twitter:description" content="Work and build your career in Europe with expert guidance." />

    <!-- Business details for search engines -->
    <script type="application/ld+json">
      {
        "@@context": "https://schema.org",
        "@@type": "EmploymentAgency",
        "name": "Bongo Overseas",
        "slogan": "Your Global Career Partner",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/bongo-overseas-logo.png') }}",
        "telephone": "+8801735908950",
        "email": "info@bongooverseas.com",
        "address": {
          "@@type": "PostalAddress",
          "streetAddress": "Link Road",
          "addressLocality": "Badda, Dhaka",
          "addressCountry": "BD"
        },
        "areaServed": "BD"
      }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://images.unsplash.com" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @if (! empty($site))
      <!-- Website content from the database (countries, job sectors, services) -->
      <script>window.__SITE_DATA__ = @json($site);</script>
    @endif

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/main.tsx'])
  </head>
  <body>
    <div id="root"></div>
    <noscript>
      <p style="padding:2rem;font-family:sans-serif">Please enable JavaScript to view the Bongo Overseas website. Call us: 01735-908950</p>
    </noscript>
  </body>
</html>
