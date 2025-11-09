@extends('frontend.layouts.app')

@section('title', 'ติดต่อเรา')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card-fun contact-card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title mb-4">ข้อมูลการติดต่อ</h4>

                    <div class="d-flex mb-4 contact-item">
                        <div class="flex-shrink-0">
                            <div class="contact-icon-fun">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h5 class="mb-1">ที่อยู่</h5>
                            <p class="mb-0 text-muted">
                                {!! $about->address ? nl2br(e($about->address)) : '123 ถนนสุขุมวิท แขวงคลองเตย<br>เขตคลองเตย กรุงเทพฯ 10110' !!}
                            </p>
                        </div>
                    </div>

                    <div class="d-flex mb-4 contact-item">
                        <div class="flex-shrink-0">
                            <div class="contact-icon-fun">
                                <i class="fas fa-phone"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h5 class="mb-1">เบอร์โทรศัพท์</h5>
                            <p class="mb-0">
                                <a href="tel:{{ $about->phone ?: '02-123-4567' }}" class="text-muted text-decoration-none">
                                    {{ $about->phone ?: '02-123-4567' }}
                                </a>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex mb-4 contact-item">
                        <div class="flex-shrink-0">
                            <div class="contact-icon-fun">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h5 class="mb-1">อีเมล</h5>
                            <p class="mb-0">
                                <a href="mailto:{{ $about->email ?: 'info@kidscafe.com' }}" class="text-muted text-decoration-none">
                                    {{ $about->email ?: 'info@kidscafe.com' }}
                                </a>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex contact-item">
                        <div class="flex-shrink-0">
                            <div class="contact-icon-fun">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h5 class="mb-1">เวลาทำการ</h5>
                            <p class="mb-0 text-muted">
                                {!! $about->opening_hours ? nl2br(e($about->opening_hours)) : 'จันทร์ - ศุกร์: 10:00 - 20:00<br>เสาร์ - อาทิตย์: 09:00 - 21:00' !!}
                            </p>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">ติดตามเราได้ที่</h5>
                    <div class="d-flex gap-3 mb-4">
                        @if($about->facebook_url)
                            <a href="{{ $about->facebook_url }}" class="btn btn-outline-primary" target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif
                        @if($about->twitter_url)
                            <a href="{{ $about->twitter_url }}" class="btn btn-outline-info" target="_blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                        @endif
                        @if($about->instagram_url)
                            <a href="{{ $about->instagram_url }}" class="btn btn-outline-danger" target="_blank">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif
                        @if($about->line_url)
                            <a href="{{ $about->line_url }}" class="btn btn-outline-success" target="_blank">
                                <i class="fab fa-line"></i>
                            </a>
                        @endif
                    </div>

                    <!-- Embedded map moved into the contact card (under social links) -->
                    <div class="map-wrapper mt-3">
                        <h5 class="mb-3">แผนที่</h5>
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $about->google_map_url ?: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.5!2d100.55!3d13.72!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTPCsDA0JzEyLjAiTiAxMDDCsDMzJzAwLjAiRQ!5e0!3m2!1sth!2sth!4v1234567890' }}"
                                    allowfullscreen="" loading="lazy" class="rounded" style="border:0;">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
    </div>
</div>
@endsection
