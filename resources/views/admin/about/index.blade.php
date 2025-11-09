@extends('admin.layouts.app')

@section('title', 'จัดการหน้าเกี่ยวกับเรา')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">จัดการหน้าเกี่ยวกับเรา</h3>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">รายละเอียดเกี่ยวกับเรา</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="6">{{ old('description', $about->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="image" class="form-label">รูปภาพเกี่ยวกับเรา</label>
                        @if($about->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $about->image) }}" 
                                     alt="About Image" 
                                     class="img-thumbnail"
                                     style="max-height: 200px;">
                            </div>

                            <div class="mb-2">
                                <small class="form-text text-muted">หากต้องการให้หน้าหลักกลับเป็นไอคอน ให้ใช้ตัวเลือกในส่วน "รูปภาพหน้าหลัก (hero)" ด้านล่าง</small>
                            </div>
                        @endif

                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">รองรับไฟล์: JPG, JPEG, PNG ขนาดไม่เกิน 2MB</small>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12 mb-3">
                        <label for="hero_image" class="form-label">รูปภาพหน้าหลัก (hero)</label>
                        @if($about->hero_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $about->hero_image) }}" 
                                     alt="Hero Image" 
                                     class="img-thumbnail"
                                     style="max-height: 200px; width:auto;">
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" value="1" id="remove_hero_image" name="remove_hero_image">
                                <label class="form-check-label" for="remove_hero_image">
                                    ลบรูปหน้าหลัก (กลับเป็นไอคอนเริ่มต้น)
                                </label>
                            </div>
                        @endif

                        <input type="file" class="form-control @error('hero_image') is-invalid @enderror" 
                               id="hero_image" name="hero_image">
                        @error('hero_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">รองรับไฟล์: JPG, JPEG, PNG ขนาดไม่เกิน 2MB</small>
                    </div>
                </div>

                <hr class="my-4">
                <h5>ข้อมูลติดต่อ</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="address" class="form-label">ที่อยู่</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" 
                                  name="address" 
                                  rows="3">{{ old('address', $about->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="opening_hours" class="form-label">เวลาทำการ</label>
                        <textarea class="form-control @error('opening_hours') is-invalid @enderror" 
                                  id="opening_hours" 
                                  name="opening_hours" 
                                  rows="3">{{ old('opening_hours', $about->opening_hours) }}</textarea>
                        @error('opening_hours')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">เบอร์โทรศัพท์</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" 
                               value="{{ old('phone', $about->phone) }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">อีเมล</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" 
                               value="{{ old('email', $about->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">
                <h5>Social Media</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="facebook_url" class="form-label">Facebook URL</label>
                        <input type="url" class="form-control @error('facebook_url') is-invalid @enderror" 
                               id="facebook_url" name="facebook_url" 
                               value="{{ old('facebook_url', $about->facebook_url) }}">
                        @error('facebook_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="twitter_url" class="form-label">Twitter URL</label>
                        <input type="url" class="form-control @error('twitter_url') is-invalid @enderror" 
                               id="twitter_url" name="twitter_url" 
                               value="{{ old('twitter_url', $about->twitter_url) }}">
                        @error('twitter_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="instagram_url" class="form-label">Instagram URL</label>
                        <input type="url" class="form-control @error('instagram_url') is-invalid @enderror" 
                               id="instagram_url" name="instagram_url" 
                               value="{{ old('instagram_url', $about->instagram_url) }}">
                        @error('instagram_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="line_url" class="form-label">LINE URL</label>
                        <input type="url" class="form-control @error('line_url') is-invalid @enderror" 
                               id="line_url" name="line_url" 
                               value="{{ old('line_url', $about->line_url) }}">
                        @error('line_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="google_map_url" class="form-label">Google Maps Embed URL</label>
                    <textarea class="form-control @error('google_map_url') is-invalid @enderror" 
                              id="google_map_url" 
                              name="google_map_url" 
                              rows="3" 
                              placeholder="https://www.google.com/maps/embed?pb=...">{{ old('google_map_url', $about->google_map_url) }}</textarea>
                    @error('google_map_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">URL สำหรับแสดงแผนที่จาก Google Maps</small>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> บันทึก
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
