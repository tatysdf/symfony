<?php

namespace App\Controller\Admin;

use App\Entity\Category;
use App\Entity\Slug;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;

class CategoryCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Category::class;
    }

       public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Category')
            ->setEntityLabelInPlural('Categories');

    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
          
            TextField::new('Name')->setLabel('nom de la catégorie')->setHelp('saisir le nom de la catégorie'),
            SlugField::new('Slug')->setLabel('url')->setTargetFieldName('Name')->setHelp('saisir le slug'),
        ];
    }
    
}
