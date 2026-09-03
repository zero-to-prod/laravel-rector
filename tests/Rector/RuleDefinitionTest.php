<?php

declare(strict_types=1);

use Symplify\RuleDocGenerator\Contract\CodeSampleInterface;
use Symplify\RuleDocGenerator\Contract\DocumentedRuleInterface;
use ZeroToProd\LaravelRector\Rector\AddReadonlyToClassWithTraitRector;
use ZeroToProd\LaravelRector\Rector\AddTypeToConstOnReadonlyClassRector;
use ZeroToProd\LaravelRector\Rector\CollapseSingleLineDocblockRector;
use ZeroToProd\LaravelRector\Rector\EnforceControllerSuffixRector;
use ZeroToProd\LaravelRector\Rector\EnforceInvokableControllerRector;
use ZeroToProd\LaravelRector\Rector\EnforceInvokableControllerRouteRector;
use ZeroToProd\LaravelRector\Rector\EnforceRegisteredClassRector;
use ZeroToProd\LaravelRector\Rector\ForbidAttributedClassDependencyRector;
use ZeroToProd\LaravelRector\Rector\ForbidBladeAttributeValueRector;
use ZeroToProd\LaravelRector\Rector\ForbidClassDependencyRector;
use ZeroToProd\LaravelRector\Rector\ForbidClassUsageRector;
use ZeroToProd\LaravelRector\Rector\ForbidCommentPhraseRector;
use ZeroToProd\LaravelRector\Rector\ForbidDuplicateBladeElementRector;
use ZeroToProd\LaravelRector\Rector\ForbidKeywordUsageRector;
use ZeroToProd\LaravelRector\Rector\ForbidNamespaceDependencyRector;
use ZeroToProd\LaravelRector\Rector\RenameParamToMatchTypeExactCaseRector;

it('documents what it does with a before and after sample', function (DocumentedRuleInterface $Rector): void {
    $RuleDefinition = $Rector->getRuleDefinition();

    expect($RuleDefinition->getDescription())->not->toBeEmpty()
        ->and($RuleDefinition->getCodeSamples())->not->toBeEmpty();

    foreach ($RuleDefinition->getCodeSamples() as $CodeSample) {
        expect($CodeSample)->toBeInstanceOf(CodeSampleInterface::class)
            ->and($CodeSample->getBadCode())->not->toBe($CodeSample->getGoodCode());
    }
})->with([
    fn (): AddReadonlyToClassWithTraitRector => new AddReadonlyToClassWithTraitRector,
    // The constructor dependencies play no part in the documentation
    fn (): AddTypeToConstOnReadonlyClassRector => new ReflectionClass(AddTypeToConstOnReadonlyClassRector::class)->newInstanceWithoutConstructor(),
    fn (): CollapseSingleLineDocblockRector => new CollapseSingleLineDocblockRector,
    fn (): EnforceControllerSuffixRector => new EnforceControllerSuffixRector,
    fn (): EnforceRegisteredClassRector => new EnforceRegisteredClassRector,
    fn (): EnforceInvokableControllerRector => new EnforceInvokableControllerRector,
    fn (): EnforceInvokableControllerRouteRector => new EnforceInvokableControllerRouteRector,
    fn (): ForbidAttributedClassDependencyRector => new ReflectionClass(ForbidAttributedClassDependencyRector::class)->newInstanceWithoutConstructor(),
    fn (): ForbidBladeAttributeValueRector => new ForbidBladeAttributeValueRector,
    fn (): ForbidClassDependencyRector => new ForbidClassDependencyRector,
    fn (): ForbidClassUsageRector => new ForbidClassUsageRector,
    fn (): ForbidCommentPhraseRector => new ForbidCommentPhraseRector,
    fn (): ForbidDuplicateBladeElementRector => new ForbidDuplicateBladeElementRector,
    fn (): ForbidKeywordUsageRector => new ForbidKeywordUsageRector,
    fn (): ForbidNamespaceDependencyRector => new ForbidNamespaceDependencyRector,
    fn (): RenameParamToMatchTypeExactCaseRector => new ReflectionClass(RenameParamToMatchTypeExactCaseRector::class)->newInstanceWithoutConstructor(),
]);
