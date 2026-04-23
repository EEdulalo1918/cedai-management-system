const boton = document.getElementById('btnMostrar');
const formulario = document.getElementById('formAgregar');
const btnOcultar = document.getElementById('FormOcultar');

boton.addEventListener('click',function(){
    formulario.classList.toggle('oculto')//quitamos la clase que oculta el formulario
    if(formulario.classList.contains('oculto')){//si es verdadero que no tiene la clase oculto
        boton.textContent ='Agregar';
    }else{
       // boton.style.display = "none";
       boton.textContent = 'Cerrar';
       boton.style.margin  = '15px';
    }
});
//ocultamos el formualrio una ves que se agregre los datos
btnOcultar.addEventListener('click',function(){
    formulario.classList.toggle('oculto');
    boton.textContent ='Agregar';
    

});
