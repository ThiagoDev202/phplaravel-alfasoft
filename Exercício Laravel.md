# **Contact Management**

# **Web application**

## Develop a CRUD Laravel web application to manage contacts

## 

## Application Features

The web application should have 5 features:

1 \- An index page with a list of existing contacts.

2 \- A page with a form for adding new contacts.

3 \- A page for showing contact details (should be a page, not a popup).

4 \- Allow editing an existing record

5 \- Allow deletion of an existing record

## 

## Considerations

A contact is an entity with 4 fields: ID, Name, Contact and email address. Name should be a string of any size greater than 5, contact should be 9 digits, and email should be a valid email.

Each row in the index page should have a link to edit the contact, and a button to delete the contact. The delete should perform a soft delete of the record, using Laravel features.

The contact details page should show all the fields of the contact plus the edit link and the delete button. A standalone page should be implemented for showing the details of a contact, and not a popup displaying the information.

Contact and email address should be unique, two contacts cannot have the same.

Any needed database structure information or data should be added using migrations and / or seeds.

Always use Laravel native features when possible, including routes, controllers, form validation rules, soft deletes and other features.

**THIS EXERCISE SHOULD NOT BE DONE USING CHATGPT / GEMINI OR SIMILAR TOOLS. CODE DEVELOPMENT SKILLS WILL BE EVALUATED FURTHER WITH A LIVE CODING TEST AND ALL APPLICANTS USING SIMILAR AI TOOLS WILL BE REJECTED IMMEDIATELY.**

## 

## Additional Requirements

The following requirements should be implemented if within test execution time:

- Allow viewing the list of contacts by anyone, but the other features should only be accessed by an authenticated user. This can be a static user previously created. If this feature is implemented, the username for the authenticated user should be ‘admin@admin.com’ and the password should be ‘123456’.  
- Implement tests for checking form validation errors when adding or editing contacts.

## 

## Development steps

1 \- Access CloudCMD (file manager and terminal)

2 \- Create and Initialize a repository and push the baseline version of the Laravel site to it

3 \- Make several pushes with code changes according to best practices

## Notes

The development environment already comes with Laravel 10 preinstalled. In case of any error, one can install a fresh version of Laravel through the command line or through the CloudCMD file manager.

If installing a new version of Laravel, do not delete the .env and .htaccess files, or the environment will stop working, and the exercise will not be taken into consideration.

**The exercise environment uses PHP version 8.1, you will need to create code that is compatible with this PHP version.**

The env and .htaccess files are required for the proper functioning of the environment, and are already present in the environment. Please do not delete or change these files unless strictly necessary.

You do not need to and should not run npm serve. The exercise environment is ready to present the application as long as it is properly configured. If you need to install npm dependencies, you should run “npn run dev” or equivalent, and the same for composer, as detailed below.

### Composer

Composer is needed for Laravel, and is available in the container used for the exercise. To use composer, execute the commands below (or other needed commands):

`composer install`  
`composer update`  
`composer dump-autoload`

### GIT

For repository management, use an external repository (gitlab, bitbucket or github) as long as the repository is public.