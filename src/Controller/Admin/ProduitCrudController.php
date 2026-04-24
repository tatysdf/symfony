<?php

namespace App\Controller\Admin;

use App\Entity\Produit;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ProduitCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Produit::class;
    }
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Product')
            ->setEntityLabelInPlural('Products');
    }


    public function configureFields(string $pageName): iterable
    {
        return [

            TextField::new('name')->setLabel('nom du produit')->setHelp("Entrer le nom"),
            SlugField::new('Slug')->setLabel('url')->setTargetFieldName('name')->setHelp('saisir le slug'),
            AssociationField::new("category")->setLabel('catégorie'),
            ImageField::new("image")->setLabel('image')->setHelp('chosir une image')
                ->setUploadedFileNamePattern("[year]-[month]-[day]-[contenthash].[extension]")
                ->setBasePath("/images")
                ->setUploadDir('public/images'),
            ChoiceField::new('tva')->setLabel("tva")->setChoices([
                '5,5' => "5.5",
                '20' => '20',
            ]),
            ChoiceField::new('genre')->setLabel("genre")->setChoices([
                'drame' => "drama",
                'joyeuse' => 'joyeux',
            ]),
              NumberField::new("annee")->setLabel('annee')->setHelp('Année du produit'),

            NumberField::new("price")->setLabel('price')->setHelp('Prix du produit'),
            TextEditorField::new('description')->setLabel("description")->setHelp('Description du produit'),


        ];
    }
}
