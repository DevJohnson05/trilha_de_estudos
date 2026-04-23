import { renderContactPage } from './contat.js';

function body() {
  return {
    title: "Home Page",
    content: ` 
      <h1>Bem vindo(a) a minha página home</h1>
      <p>Esta é a página principal do meu site.</p>
  `};
}

export { body, renderContactPage };