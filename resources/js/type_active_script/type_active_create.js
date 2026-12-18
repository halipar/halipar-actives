import Swal from 'sweetalert2'
import $ from 'jquery';

const typeForm = document.querySelector('.create-ta-form');

if (typeForm) {

    const tName = document.getElementById('type-active-name');
    const tForm = document.getElementById('create-type-active-form');
    const cName = document.getElementById('type-active-category');

    tForm.addEventListener('submit', (e) => {
        e.preventDefault();


        if (!tName.value || !cName.value) {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Todos os campos precisam ser preenchidos!",
            });
            return;
        }

        const tFormdata = new FormData(tForm);
        const token = document.querySelector('input[name="_token"]').value;



        $.ajax({
            url: tForm.action,
            type: 'POST',
            data: tFormdata,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token
            },
            success: function (data) {

                Swal.fire({
                    title: "Sucesso!",
                    text: data.message,
                    icon: "success"

                }).then(() => {

                    location.reload();
                });
            },
            error: function (xhr) { //o xhr serve como abreviação para XMLHttpRequest, ou seja, não é usando apenas para o bloco de erro, mas como coloquei ele no erro, isso fará com que todas as requisições que não forem um success serão tidas como um erro.

                if (xhr.status === 422) {
                    Swal.fire({
                        icon: "warning",
                        title: "Atenção!",
                        text: xhr.responseJSON.message
                    });
                } else if(xhr.responseJSON){

                    Swal.fire({
                        icon: "error",
                        title: xhr.responseJSON.status || "Erro!",
                        text: xhr.responseJSON.message
                    });

                }
                else {
                    Swal.fire({
                        icon: "error",
                        title: "Atenção!",
                        text: "Erro de conexão. Verifique sua rede ou servidor."
                    });
                }
            }
        });
    })


    

}