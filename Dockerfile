FROM httpd:latest

# Copia la pagina e il foglio di stile nella directory pubblica di Apache
COPY . /usr/local/apache2/htdocs/