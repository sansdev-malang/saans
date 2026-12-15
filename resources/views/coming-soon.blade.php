<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $comingSoon['badge_text'] ?? 'Segera Hadir' }} — {{ $site['title'] ?? 'Sekolah Alam Anak Saleh (SAANS)' }}</title>
    <meta name="description" content="{{ $comingSoon['subtitle'] ?? ($site['description'] ?? '') }}">
    @php
        $siteFavicon = $site['favicon'] ?? config('glowtide.site.favicon', 'images/header.png');
        $faviconUrl = \Illuminate\Support\Str::startsWith($siteFavicon, ['http://', 'https://']) ? $siteFavicon : asset($siteFavicon);
    @endphp
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Instrument Sans', system-ui, -apple-system, sans-serif;
            background: #04070a;
        }
        .shader-fallback {
            background: radial-gradient(circle at 20% 20%, rgba(16, 185, 129, 0.25), transparent 45%),
                        radial-gradient(circle at 80% 75%, rgba(14, 165, 233, 0.22), transparent 50%),
                        #04070a;
        }
        .noise-overlay {
            background-image: radial-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 0);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="relative min-h-full overflow-x-hidden text-white antialiased selection:bg-emerald-400/30 selection:text-white shader-fallback">

    {{-- Fullscreen WebGL Shader Canvas --}}
    <canvas id="shader-canvas" class="fixed inset-0 h-full w-full pointer-events-none" aria-hidden="true"></canvas>

    {{-- Subtle Vignette & Dot Texture --}}
    <div class="fixed inset-0 pointer-events-none noise-overlay opacity-40" aria-hidden="true"></div>
    <div class="fixed inset-0 pointer-events-none bg-gradient-to-b from-black/40 via-transparent to-black/70" aria-hidden="true"></div>

    @if (!empty($isPreview))
        <div class="relative z-20 border-b border-amber-400/30 bg-amber-500/15 backdrop-blur-md px-4 py-2 text-center text-xs text-amber-200">
            <span>Mode Pratinjau Coming Soon — Pengunjung publik hanya melihat halaman ini saat status aktif.</span>
            <a href="{{ route('admin.coming-soon') }}" class="ml-2 font-semibold underline underline-offset-4 hover:text-white">Kembali ke Pengaturan Admin</a>
        </div>
    @endif

    <main class="relative z-10 flex min-h-screen flex-col justify-between px-6 py-8 sm:px-10 lg:px-16">
        {{-- Top Brand Bar --}}
        <header class="flex items-center justify-between">
            <div class="inline-flex items-center gap-3">
                <img src="{{ asset('images/header.png') }}" alt="{{ $site['name'] ?? 'SAANS' }}" class="h-10 w-10 rounded-full border border-white/20 bg-white/95 object-contain p-1 shadow-lg">
                <div>
                    <span class="block text-sm font-bold tracking-wide text-white">{{ $site['name'] ?? 'SAANS' }}</span>
                    <span class="block text-[11px] text-white/65">Sekolah Alam Anak Saleh</span>
                </div>
            </div>
        </header>

        {{-- Center Hero Content (No Timer) --}}
        <section class="mx-auto my-auto max-w-3xl py-16 text-center">
            <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs font-semibold tracking-wider uppercase text-white/90 backdrop-blur-md shadow-lg">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                </span>
                <span>{{ $comingSoon['badge_text'] ?? 'Segera Hadir' }}</span>
            </div>

            <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl leading-[1.12] drop-shadow-sm">
                {{ $comingSoon['title'] ?? 'Sesuatu yang Bermakna Sedang Disiapkan' }}
            </h1>

            @if (!empty($comingSoon['subtitle']))
                <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-white/75 sm:text-lg">
                    {{ $comingSoon['subtitle'] }}
                </p>
            @endif

            {{-- Contact Pills --}}
            @if (!empty($site['email']) || !empty($site['press_email']) || !empty($site['press_phone']))
                <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
                    @php
                        $contactEmail = $site['press_email'] ?? $site['email'] ?? null;
                    @endphp
                    @if ($contactEmail)
                        <a href="mailto:{{ $contactEmail }}" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-5 py-2.5 text-xs font-semibold text-white backdrop-blur-md transition hover:border-white/40 hover:bg-white/20">
                            <svg class="h-4 w-4 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ $contactEmail }}</span>
                        </a>
                    @endif

                    @if (!empty($site['press_phone']))
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-black/25 px-5 py-2.5 text-xs font-medium text-white/85 backdrop-blur-md">
                            <svg class="h-4 w-4 text-white/75" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ $site['press_phone'] }}</span>
                        </span>
                    @endif
                </div>
            @endif
        </section>

        {{-- Footer --}}
        <footer class="flex flex-col items-center justify-between gap-2 border-t border-white/10 pt-5 text-[11px] text-white/50 sm:flex-row">
            <span>&copy; {{ date('Y') }} {{ $site['title'] ?? 'Sekolah Alam Anak Saleh (SAANS) Malang' }}</span>
            <span>Malang, Jawa Timur</span>
        </footer>
    </main>

    {{-- WebGL Domain-Warped Aurora Shader --}}
    <script>
        (function () {
            const canvas = document.getElementById('shader-canvas');
            if (!canvas) return;

            const gl = canvas.getContext('webgl', { alpha: false, antialias: false, powerPreference: 'low-power' })
                    || canvas.getContext('experimental-webgl');
            if (!gl) return;

            const palettes = {
                aurora: {
                    a: [0.02, 0.08, 0.10],
                    b: [0.04, 0.48, 0.38],
                    c: [0.12, 0.68, 0.82]
                },
                nebula: {
                    a: [0.04, 0.03, 0.12],
                    b: [0.36, 0.18, 0.68],
                    c: [0.14, 0.56, 0.88]
                },
                ember: {
                    a: [0.09, 0.04, 0.03],
                    b: [0.68, 0.28, 0.10],
                    c: [0.92, 0.64, 0.22]
                }
            };

            const selectedPalette = palettes[@json($comingSoon['shader_palette'] ?? 'aurora')] || palettes.aurora;

            const vertexSource = `
                attribute vec2 a_position;
                void main() {
                    gl_Position = vec4(a_position, 0.0, 1.0);
                }
            `;

            const fragmentSource = `
                precision highp float;
                uniform vec2 u_resolution;
                uniform float u_time;
                uniform vec2 u_mouse;
                uniform vec3 u_colorA;
                uniform vec3 u_colorB;
                uniform vec3 u_colorC;

                float hash(vec2 p) {
                    return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453123);
                }

                float noise(vec2 p) {
                    vec2 i = floor(p);
                    vec2 f = fract(p);
                    vec2 u = f * f * (3.0 - 2.0 * f);
                    return mix(
                        mix(hash(i + vec2(0.0, 0.0)), hash(i + vec2(1.0, 0.0)), u.x),
                        mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), u.x),
                        u.y
                    );
                }

                float fbm(vec2 p) {
                    float value = 0.0;
                    float amp = 0.5;
                    mat2 rot = mat2(0.80, 0.60, -0.60, 0.80);
                    for (int i = 0; i < 5; i++) {
                        value += amp * noise(p);
                        p = rot * p * 2.02;
                        amp *= 0.5;
                    }
                    return value;
                }

                void main() {
                    vec2 uv = gl_FragCoord.xy / u_resolution.xy;
                    vec2 p = (gl_FragCoord.xy - 0.5 * u_resolution.xy) / min(u_resolution.x, u_resolution.y);

                    vec2 mouseOffset = (u_mouse - 0.5) * 0.35;
                    float t = u_time * 0.14;

                    vec2 q = vec2(
                        fbm(p + vec2(0.0, 0.0) + t + mouseOffset * 0.4),
                        fbm(p + vec2(5.2, 1.3) - t * 0.8)
                    );

                    vec2 r = vec2(
                        fbm(p + 3.2 * q + vec2(1.7, 9.2) + 0.18 * t),
                        fbm(p + 3.2 * q + vec2(8.3, 2.8) - 0.15 * t)
                    );

                    float f = fbm(p + 2.8 * r);

                    vec3 col = mix(u_colorA, u_colorB, clamp(f * 1.45, 0.0, 1.0));
                    col = mix(col, u_colorC, clamp(length(q) * 0.72, 0.0, 1.0));

                    float highlight = smoothstep(0.55, 0.98, f) * 0.32;
                    col += highlight * u_colorC;

                    // Soft radial vignette
                    float dist = length(uv - 0.5);
                    col *= smoothstep(1.05, 0.25, dist);

                    gl_FragColor = vec4(col, 1.0);
                }
            `;

            function compileShader(type, source) {
                const shader = gl.createShader(type);
                gl.shaderSource(shader, source);
                gl.compileShader(shader);
                if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
                    gl.deleteShader(shader);
                    return null;
                }
                return shader;
            }

            const vert = compileShader(gl.VERTEX_SHADER, vertexSource);
            const frag = compileShader(gl.FRAGMENT_SHADER, fragmentSource);
            if (!vert || !frag) return;

            const program = gl.createProgram();
            gl.attachShader(program, vert);
            gl.attachShader(program, frag);
            gl.linkProgram(program);
            if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return;

            gl.useProgram(program);

            const buffer = gl.createBuffer();
            gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
            gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([
                -1, -1, 1, -1, -1, 1,
                -1, 1, 1, -1, 1, 1
            ]), gl.STATIC_DRAW);

            const posLoc = gl.getAttribLocation(program, 'a_position');
            gl.enableVertexAttribArray(posLoc);
            gl.vertexAttribPointer(posLoc, 2, gl.FLOAT, false, 0, 0);

            const resLoc = gl.getUniformLocation(program, 'u_resolution');
            const timeLoc = gl.getUniformLocation(program, 'u_time');
            const mouseLoc = gl.getUniformLocation(program, 'u_mouse');
            const colorALoc = gl.getUniformLocation(program, 'u_colorA');
            const colorBLoc = gl.getUniformLocation(program, 'u_colorB');
            const colorCLoc = gl.getUniformLocation(program, 'u_colorC');

            gl.uniform3fv(colorALoc, selectedPalette.a);
            gl.uniform3fv(colorBLoc, selectedPalette.b);
            gl.uniform3fv(colorCLoc, selectedPalette.c);

            let mouseX = 0.5;
            let mouseY = 0.5;
            let targetX = 0.5;
            let targetY = 0.5;

            window.addEventListener('pointermove', (e) => {
                targetX = e.clientX / Math.max(window.innerWidth, 1);
                targetY = 1.0 - (e.clientY / Math.max(window.innerHeight, 1));
            }, { passive: true });

            function resize() {
                const dpr = Math.min(window.devicePixelRatio || 1, 1.75);
                canvas.width = Math.floor(window.innerWidth * dpr);
                canvas.height = Math.floor(window.innerHeight * dpr);
                gl.viewport(0, 0, canvas.width, canvas.height);
            }

            window.addEventListener('resize', resize);
            resize();

            const start = performance.now();
            function render(now) {
                mouseX += (targetX - mouseX) * 0.04;
                mouseY += (targetY - mouseY) * 0.04;

                gl.uniform2f(resLoc, canvas.width, canvas.height);
                gl.uniform1f(timeLoc, (now - start) * 0.001);
                gl.uniform2f(mouseLoc, mouseX, mouseY);

                gl.drawArrays(gl.TRIANGLES, 0, 6);
                requestAnimationFrame(render);
            }

            requestAnimationFrame(render);
        })();
    </script>
</body>
</html>
