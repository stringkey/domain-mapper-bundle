<?php declare(strict_types=1);

namespace Stringkey\MapperBundle\Form;

use Stringkey\MapperBundle\Registry\MappableEntityRegistry;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Offers the classes that implement MappableEntityInterface, labelled by their entity name.
 */
class MappableEntityChoiceType extends AbstractType
{
    public function __construct(private readonly MappableEntityRegistry $registry)
    {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefault('choices', $this->registry->getOptions());
        $resolver->setDefault('expanded', false);
        $resolver->setDefault('multiple', false);
        $resolver->setAllowedValues('multiple', false);
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }
}
