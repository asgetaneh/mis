<?php

namespace App\Form;

use App\Entity\Building;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Helper\Helper;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\Extension\Core\Type\DateType;



class BuildingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
       
         $locales = Helper::locales();
        $data = $options['data'];
        foreach ($locales as $key => $value) {
            $builder
              
                    ->add($value, null, [
                    'mapped' => false, 'label' => $key . " Translation Building Name", 'required' => $value == "en",
                    'data' => $data->translate($value)->getName(),
                    'attr' => ['class' => 'form-control']
                ])
                ->add($value . "code", null, [
                    'mapped' => false, 'label' => $key . " Translation Code", 'required' => $value == "en", 
                    'data' => $data->translate($value)->getCode(),
                    'attr' => ['class' => 'autosize-transition']
                ])
                ->add($value . "location", CKEditorType::class, [
                    'mapped' => false, 'label' => $key . " Translation Location", 'required' => $value == "en",
                    'data' => $data->translate($value)->getLocation(),
                    'config_name' => 'my_config'
                   ,

                ])
                ->add($value . "description", CKEditorType::class, [
                    'mapped' => false, 'label' => $key . "Translation Description", 'required' => $value == "en",
                    'data' => $data->translate($value)->getDescription(),
                    'attr' => ['class' => 'autosize-transition form-control']
                ]) ;
        }
        $builder  ->add('number_of_floor')
                ->add('latitude')
            ->add('longitude')
            ->add('completed_date', DateType::class, [   'widget' => 'single_text' ])
            ->add('cost_to_complete')
            ->add('current_cost'); 
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Building::class,
        ]);
    }
}
