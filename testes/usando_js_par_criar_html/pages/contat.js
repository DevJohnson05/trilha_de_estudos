function renderContactPage() {
  return {
    title: "Contato",
    css: "assets/css/bootstrap.min.css",
    content: `
      <div class = "container mt-5">
        <h1 class = "text-center">Contact Us</h1>
        <div class = "d-flex justify-content-center align-items-center ">
          <form action="/submit-contact" method="post" class = "form form-control m-3 p-3 border border-dark rounded bg-light">
            <label for="name" class = "form-label">
              Name:
              <input type="text" name="name" />
            </label>
            <br />
            <label for="email" class = "form-label">
              Email:
              <input type="email" name="email" />
            </label>
            <br />
            <label for="message" class = "form-label">
              Message:
              <textarea name="message"></textarea>
            </label>
            <br />
            <button type="submit" class = "btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    `
  };
}

export { renderContactPage };