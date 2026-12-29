# RescueNest · Implementation class diagram

~~~mermaid
classDiagram
    class User {
        +id
        +name
        +email
        -password
        +role
        +casts()
    }
    class Entry {
        +id
        +user_id
        +parent_id
        +kind
        +status
        +title
        +body
        +area
        +animal
        +photo
        +details
        +author()
        +parent()
        +children()
        +photoUrl()
    }
    class SavedItem {
        <<table>>
        +user_id
        +entry_id
    }
    class CommunityController {
        +browse()
        +create()
        +show()
        +update()
        +action()
        +inbox()
        +saved()
        -authorizeCreate()
        -input()
        -canView()
    }
    class AccountController {
        +register()
        +login()
        +update()
        +logout()
    }
    User "1" --> "0..*" Entry : authors
    Entry "0..1" --> "0..*" Entry : parent of
    User "1" --> "0..*" SavedItem : saves
    Entry "1" --> "0..*" SavedItem : bookmarked as
    CommunityController ..> Entry
    CommunityController ..> SavedItem
    AccountController ..> User
    CommunityController ..> Blade : renders
    AccountController ..> Blade : renders
~~~

SavedItem represents the saved_items join table used by the query builder. There is no SavedItem PHP class. Its primary key is the pair of foreign keys. Account recovery also uses password_reset_tokens.

Each pet, listing or shop is an Entry. The kind field selects an allowed form definition. An update has a pet parent, comments can have update or comment parents, adoption applications have adoption parents and reviews have shop parents. Every author references users. The database checks foreign keys. Application rules restrict parent kinds, ownership and state transitions. Flexible JSON details avoid many nullable columns but make indexing and per-kind database constraints harder.
