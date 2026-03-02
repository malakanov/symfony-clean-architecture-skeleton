<?php

declare(strict_types=1);

namespace App\Infrastructure\Controller\Web\Admin;

use App\Domain\ApiToken\Enum\RoleEnum;
use App\Infrastructure\Entity\ApiTokenOrmEntity;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<ApiTokenOrmEntity>
 */
class ApiTokenEntityCrudController extends AbstractCrudController
{
    #[\Override]
    public static function getEntityFqcn(): string
    {
        return ApiTokenOrmEntity::class;
    }

    #[\Override]
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('API Токен')
            ->setEntityLabelInPlural('API Токены')
            ->setPageTitle('index', 'Список токенов')
            ->setPageTitle('new', 'Создать токен')
            ->setPageTitle('edit', 'Редактировать токен');
    }

    #[\Override]
    public function createEntity(string $entityFqcn)
    {
        return new ApiTokenOrmEntity(token: bin2hex(random_bytes(32)), identifier: '');
    }

    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('token', 'Токен')->setFormTypeOption('disabled', true),
            TextField::new('identifier', 'Идентификатор'),
            ChoiceField::new('roles', 'Роли')
                ->setChoices(array_column(RoleEnum::cases(), 'value', 'value'))
                ->allowMultipleChoices(),
            BooleanField::new('active', 'Активен'),
            DateTimeField::new('expiresAt', 'Дата истечения активности'),
        ];
    }
}
