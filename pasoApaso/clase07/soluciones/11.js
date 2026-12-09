// funciones
class ModalDatos extends HTMLElement {
    constructor() {
        super();
        // Abrimos el Shadow DOM para encapsular la vista
        this.attachShadow({ mode: 'open' });

        // Inyectamos el CSS exacto y la estructura HTML
        this.shadowRoot.innerHTML = `
            <style>
                /* Estilos generales de la ventana modal */
                dialog {
                    border: none;
                    border-radius: 12px;
                    padding: 2.5rem;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
                    max-width: 400px;
                    width: 100%;
                    font-family: system-ui, sans-serif;
                }

                /* El oscurecimiento y desenfoque del fondo (Top Layer) */
                dialog::backdrop {
                    background-color: rgba(0, 0, 0, 0.6);
                    backdrop-filter: blur(4px); 
                }

                /* Separación de los bloques del formulario */
                dialog form div {
                    margin-bottom: 1.5rem;
                    display: flex;
                    flex-direction: column;
                }

                /* Estilo de las etiquetas */
                dialog label {
                    font-weight: bold;
                    margin-bottom: 0.4rem;
                    color: #333;
                }

                /* Cajas de texto limpias y legibles */
                dialog input {
                    padding: 0.75rem;
                    border: 1px solid #ccc;
                    border-radius: 6px;
                    font-size: 1rem;
                    outline: none;
                    transition: border-color 0.3s;
                }

                /* Efecto al hacer clic dentro del input */
                dialog input:focus {
                    border-color: #007BFF;
                    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
                }

                /* Botón de guardar resultón */
                dialog button[type="submit"] {
                    background-color: #007BFF;
                    color: white;
                    border: none;
                    padding: 0.8rem;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: bold;
                    font-size: 1rem;
                    width: 100%;
                    margin-top: 1rem;
                    transition: background-color 0.2s;
                }

                dialog button[type="submit"]:hover {
                    background-color: #0056b3;
                }
            </style>

            <button type="button" id="btnAbrir"> +Nuevo</button>
            
            <dialog id="ventanaModal">
                <form method="dialog">
                    <div>
                        <label for="nombre">Nombre</label>
                        <input type="text" name="nombre" id="nombre">
                    </div>
                    <div>
                        <label for="apellido">Apellido</label>
                        <input type="text" name="apellido" id="apellido">
                    </div>
                    <div>
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email">
                    </div>
                    <button type="submit" value="guardar">Guardar</button>
                    <!-- Ojo: este botón también cogerá el estilo azul porque es type="submit" -->
                    <button type="submit" value="cancelar">Cancelar</button>
                </form>
            </dialog>
        `;
    }

    connectedCallback() {
        // En el Shadow DOM buscamos los elementos desde this.shadowRoot
        const dialogo = this.shadowRoot.querySelector('#ventanaModal');
        const botonAbrir = this.shadowRoot.querySelector('#btnAbrir');
        const formulario = this.shadowRoot.querySelector('form');

        botonAbrir.addEventListener('click', () => {
            // constantes y variables locales

            // constantes al DOM

            // entradas

            // procesamiento

            // salidas
            dialogo.showModal();
        });

        dialogo.addEventListener('close', () => {
            // constantes y variables locales

            // constantes al DOM

            // entradas

            // procesamiento
            if (dialogo.returnValue === 'guardar') {
                formulario.method = 'GET';

                // salidas
                formulario.submit();
            }

            if (dialogo.returnValue === 'cancelar') {
                // salidas
                formulario.reset();
            }
        });
    }
}

// Registramos el Custom Element
customElements.define('modal-datos', ModalDatos);

// variables y constantes globales

// constantes al DOM

// eventos
// constantes para apuntar a los elementos del dom que quiero controlar los eventos

// colocar escuchadores con addeventlistener. si el evento solo es para un elemento directamente con funcion anonima en caso de que se utilice para varios elementos lo mismo utilizar funcion declarada