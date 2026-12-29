{{-- Gelombang bergerak di tepi bawah banner. Tiap path berisi 2 periode identik, jadi loop tanpa sambungan. --}}
<div class="waves" aria-hidden="true">
    @foreach ([
        'M0 40C240 0 480 0 720 40S1200 80 1440 40S1920 0 2160 40S2640 80 2880 40V100H0Z',
        'M0 55C240 90 480 90 720 55S1200 20 1440 55S1920 90 2160 55S2640 20 2880 55V100H0Z',
        'M0 68C240 40 480 40 720 68S1200 96 1440 68S1920 40 2160 68S2640 96 2880 68V100H0Z',
    ] as $d)
        <svg viewBox="0 0 2880 100" preserveAspectRatio="none"><path d="{{ $d }}"/></svg>
    @endforeach
</div>
