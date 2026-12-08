/*!
    * Start Bootstrap - SB Admin v7.0.7 (https://startbootstrap.com/template/sb-admin)
    * Copyright 2013-2023 Start Bootstrap
    * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
    */
    // 
// Scripts
// 

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

});

function editSparepart(data) {
    const formOriginal = document.querySelector("#editForm");
    const formClone = formOriginal.cloneNode(true); 
    formClone.id = "editFormClone";

    // Isi datanya ke form
    for (const key in data) {
        const input = formClone.querySelector(`[name='edit_${key}']`);
        if (input) {
            input.value = data[key];
        }
    }

    // Bungkus formClone di div
    const wrapper = document.createElement("div");
    wrapper.innerHTML = `<p><strong>Mengedit:</strong> ${data.part_name}</p>`;
    wrapper.appendChild(formClone);

    Swal.fire({
        title: 'Edit Sparepart',
        html: wrapper,
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-save"></i> Simpan',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'btn btn-primary me-2',
            cancelButton: 'btn btn-secondary'
        },
        buttonsStyling: false,
        focusConfirm: false,
        preConfirm: () => {
            document.body.appendChild(formClone); // wajib, supaya bisa disubmit
            formClone.submit();
        }
    });
}
