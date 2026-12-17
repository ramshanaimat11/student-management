$(document).ready(function () {

    // Bootstrap Modal
    const modal = new bootstrap.Modal(
        document.getElementById('studentModal')
    );

    let table;

    // Load Students from Database
    function loadStudents() {

        $.ajax({
            url: 'get_students.php',
            type: 'GET',
            dataType: 'json',

            success: function (data) {

                if (table) {
                    table.clear();
                    table.rows.add(data);
                    table.draw();
                }

                else {

                    table = $('#studentTable').DataTable({

                        data: data,

                        columns: [
                            { data: 'id' },
                            { data: 'student_name' },
                            { data: 'roll_number' },
                            { data: 'email' },
                            { data: 'phone' },
                            { data: 'gender' },
                            { data: 'department' },
                            { data: 'semester' },
                            { data: 'address' },
                            { data: 'admission_date' },
                            { data: 'status' },

                            {
                                data: null,
                                orderable: false,
                                searchable: false,

                                render: function (data, type, row) {

                                    return `
                                        <button class="btn btn-warning btn-sm editBtn"
                                        data-id="${row.id}">
                                            Edit
                                        </button>

                                        <button class="btn btn-danger btn-sm deleteBtn"
                                        data-id="${row.id}">
                                            Delete
                                        </button>
                                    `;
                                }
                            }
                        ],

                        columnDefs: [
                            {
                                targets: '_all',
                                render: function (data, type, row, meta) {

                                    if (meta.col === 11) {
                                        return data;
                                    }

                                    return $.fn.dataTable.render.text()
                                        .display(data ?? '');
                                }
                            }
                        ],

                        pageLength: 5,
                        scrollX: true,
                        order: [[0, 'desc']]
                    });
                }
            },

            error: function () {
                alert('Unable to load student records.');
            }
        });
    }

    // Initial Load
    loadStudents();


    // Open Add Student Modal
    $('#addBtn').click(function () {

        $('#studentForm')[0].reset();

        $('#studentId').val('');

        $('#modalTitle').text('Add Student');

        modal.show();
    });


    // Add and Update Student
    $('#studentForm').submit(function (e) {

        e.preventDefault();

        let id = $('#studentId').val();

        let url = id
            ? 'update_student.php'
            : 'add_student.php';

        $.ajax({

            url: url,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            success: function (response) {

                alert(response.message);

                if (response.status === 'success') {

                    modal.hide();

                    $('#studentForm')[0].reset();

                    $('#studentId').val('');

                    loadStudents();
                }
            },

            error: function () {
                alert('Error while saving student.');
            }
        });
    });


    // Edit Student
    $('#studentTable').on('click', '.editBtn', function () {

        let id = $(this).data('id');

        let student = table.rows().data().toArray()
            .find(function (item) {
                return item.id == id;
            });

        if (!student) {
            alert('Student not found.');
            return;
        }

        $('#studentId').val(student.id);

        $('#student_name').val(student.student_name);
        $('#roll_number').val(student.roll_number);
        $('#email').val(student.email);
        $('#phone').val(student.phone);
        $('#gender').val(student.gender);
        $('#department').val(student.department);
        $('#semester').val(student.semester);
        $('#address').val(student.address);
        $('#admission_date').val(student.admission_date);
        $('#status').val(student.status);

        $('#modalTitle').text('Edit Student');

        modal.show();
    });


    // Delete Student
    $('#studentTable').on('click', '.deleteBtn', function () {

        let id = $(this).data('id');

        if (confirm('Are you sure you want to delete this student?')) {

            $.ajax({

                url: 'delete_student.php',
                type: 'POST',
                data: { id: id },
                dataType: 'json',

                success: function (response) {

                    alert(response.message);

                    if (response.status === 'success') {
                        loadStudents();
                    }
                },

                error: function () {
                    alert('Error while deleting student.');
                }
            });
        }
    });

});