

use case

diagrammclass



```mermaid

usecase-beta
direction LR
actor User("Customer")
actor Admin("Admin")
systemBoundary "Systeme de publication de blog"
  GestionBlog("Gérer ses blogs")
  Cree("Crée un blog")
  Supprimer("Crée un blog")
  Modifier("Modifier son blog")
  Voir("Voir son blog")
  
end
User --> GestionBlog
GestionBlog --> Cree
GestionBlog --> Supprimer
GestionBlog --> Modifier
GestionBlog --> Voir



```


```mermaid


classDiagram
 
    User <|-- Blogueur
 
    User <|-- Admin
    User : -Int id
    User : -String surname
    User : -String name
    User : -String tel
    User : -Date dateNaissance
    User: +seConnecter()
    User: +voirBlogs()
    
    class Blogueur{
        -Int age
        +gererSesBlogs()
        +PosterUnBlog(data : array) Blog
        -sonAge(dateNaissance : Date) Int
    }
    class Admin{
        +gererUsers()
        +gererBlogs()
    }
    
    class Blog{
    -Int id
    -String titre
	-String text
    -Date datePublication
    -Blogueur auteur
    }

Blogueur "1"--> "0.*"Blog


```



interface DAO

findAll

findById

create

delete

update