@extends('admin.layouts.app')

@section('title', 'จัดการหมวดหมู่')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- ฟอร์มเพิ่มหมวดหมู่ -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">เพิ่มหมวดหมู่ใหม่</h3>
                </div>
                <div class="card-body">
                    <form id="addCategoryForm" onsubmit="return false;">
                        <div class="mb-3">
                            <label for="newCategory" class="form-label">ชื่อหมวดหมู่ <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control" 
                                   id="newCategory" 
                                   name="name" 
                                   required 
                                   placeholder="กรุณากรอกชื่อหมวดหมู่">
                            <div class="invalid-feedback">
                                กรุณากรอกชื่อหมวดหมู่
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" id="submitCategory">
                            <i class="fas fa-plus me-1"></i>เพิ่มหมวดหมู่
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ตารางแสดงรายการหมวดหมู่ -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">รายการหมวดหมู่ทั้งหมด</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="categoryTable">
                            <thead>
                                <tr>
                                    <th>ชื่อหมวดหมู่</th>
                                    <th>จำนวนรายการ</th>
                                    <th class="text-end">การจัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $category)
                                <tr>
                                    <td>{{ $category }}</td>
                                    <td><span id="count-{{ $category }}">0</span> รายการ</td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <button type="button" 
                                                    class="btn btn-sm btn-warning edit-category"
                                                    data-category="{{ $category }}"
                                                    title="แก้ไขชื่อหมวดหมู่">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger delete-category"
                                                    data-category="{{ $category }}"
                                                    title="ลบหมวดหมู่">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // เช็ค CSRF token
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        if (!token) {
            console.error('CSRF token not found');
            return;
        }

        // Setup form submission
        const addCategoryForm = document.getElementById('addCategoryForm');
        const newCategoryInput = document.getElementById('newCategory');

        addCategoryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const submitBtn = document.getElementById('submitCategory');
            const category = newCategoryInput.value.trim();
            
            if (!category) {
                newCategoryInput.classList.add('is-invalid');
                return;
            }

            // Disable the submit button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>กำลังบันทึก...';
            
            addNewCategory(category)
                .finally(() => {
                    // Re-enable the submit button
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-plus me-1"></i>เพิ่มหมวดหมู่';
                });
        });

        // Setup input validation
        newCategoryInput.addEventListener('input', function() {
            this.classList.remove('is-invalid');
        });

        // Setup category management buttons
        document.querySelectorAll('.edit-category').forEach(button => {
            button.addEventListener('click', function() {
                const category = this.dataset.category;
                editCategory(category);
            });
        });

        document.querySelectorAll('.delete-category').forEach(button => {
            button.addEventListener('click', function() {
                const category = this.dataset.category;
                deleteCategory(category);
            });
        });

        // Update category counts
        updateCategoryCounts();
    });

    function addNewCategory(category) {
        return fetch('/admin/categories', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ name: category })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => Promise.reject(err));
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // แสดง SweetAlert2 แจ้งเตือนสำเร็จ
                Swal.fire({
                    title: 'สำเร็จ!',
                    text: data.message || 'เพิ่มหมวดหมู่สำเร็จ',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    document.getElementById('addCategoryForm').reset();
                    window.location.reload();
                });
            } else {
                throw new Error(data.message || 'เกิดข้อผิดพลาดในการเพิ่มหมวดหมู่');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                title: 'เกิดข้อผิดพลาด!',
                text: error.message || 'เกิดข้อผิดพลาดในการเพิ่มหมวดหมู่',
                icon: 'error',
                confirmButtonText: 'ตกลง'
            });
        });
    }

    function editCategory(category) {
        Swal.fire({
            title: 'แก้ไขชื่อหมวดหมู่',
            input: 'text',
            inputValue: category,
            inputLabel: 'กรุณาใส่ชื่อหมวดหมู่ใหม่',
            showCancelButton: true,
            confirmButtonText: 'บันทึก',
            cancelButtonText: 'ยกเลิก',
            inputValidator: (value) => {
                if (!value || value.trim() === '') {
                    return 'กรุณากรอกชื่อหมวดหมู่';
                }
                if (value === category) {
                    return 'กรุณากรอกชื่อที่แตกต่างจากเดิม';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const newName = result.value;
                fetch('{{ url("admin/categories") }}/' + encodeURIComponent(category), {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ name: newName })
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => Promise.reject(err));
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'สำเร็จ!',
                            text: 'แก้ไขชื่อหมวดหมู่สำเร็จ',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        throw new Error(data.message || 'เกิดข้อผิดพลาดในการแก้ไขหมวดหมู่');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด!',
                        text: error.message || 'เกิดข้อผิดพลาดในการแก้ไขหมวดหมู่',
                        icon: 'error',
                        confirmButtonText: 'ตกลง'
                    });
                });
            }
        });
    }

    function deleteCategory(category) {
        Swal.fire({
            title: 'คุณแน่ใจหรือไม่?',
            text: `คุณต้องการลบหมวดหมู่ "${category}" ใช่หรือไม่?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'ใช่, ลบเลย',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ url("admin/categories") }}/' + encodeURIComponent(category), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => Promise.reject(err));
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'สำเร็จ!',
                            text: 'ลบหมวดหมู่สำเร็จ',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        throw new Error(data.message || 'เกิดข้อผิดพลาดในการลบหมวดหมู่');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด!',
                        text: error.message || 'เกิดข้อผิดพลาดในการลบหมวดหมู่',
                        icon: 'error',
                        confirmButtonText: 'ตกลง'
                    });
                });
            }
        });
    }

    function updateCategoryCounts() {
        fetch('{{ route("admin.categories.counts") }}')
            .then(response => response.json())
            .then(data => {
                Object.entries(data).forEach(([category, count]) => {
                    const countElement = document.getElementById('count-' + category);
                    if (countElement) {
                        countElement.textContent = count;
                    }
                });
            });
    }
</script>
@endsection
