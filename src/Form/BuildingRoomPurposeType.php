<?php

namespace App\Form;

use App\Entity\BuildingRoomPurpose;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Helper\Helper;
use FOS\CKEditorBundle\Form\Type\CKEditorType;

class BuildingRoomPurposeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
         $locales = Helper::locales();
        $data = $options['data'];
        foreach ($locales as $key => $value) {
            $builder
              
                    ->add($value, null, [
                    'mapped' => false, 'label' => $key . " Translation Building Room Purpose Name", 'required' => $value == "en",
                    'data' => $data->translate($value)->getName(),
                    'attr' => ['class' => 'form-control']
                ])
                
                ->add($value . "description", CKEditorType::class, [
                    'mapped' => false, 'label' => $key . "Translation Description", 'required' => $value == "en",
                    'data' => $data->translate($value)->getDescription(),
                    'attr' => ['class' => 'autosize-transition form-control']
                ]) ;
        } 
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => BuildingRoomPurpose::class,
        ]);
    }
}
