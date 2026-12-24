<?php

namespace lameco\rankroute\tests\integration;

use Craft;
use lameco\rankroute\controllers\OptimizerController;
use lameco\rankroute\controllers\SeoController;
use lameco\rankroute\controllers\TextController;
use PHPUnit\Framework\Attributes\DataProvider;
use yii\web\BadRequestHttpException;

/**
 * Every action path has to dispatch to the intended controller action through the booted
 * app, and the action paths of craft-entry-optimizer and craft-seo-import must not dispatch
 * at all (ADR 0002). Both depend on Yii's module resolution, not on anything this test
 * could fake at a lower level.
 */
final class ActionDispatchTest extends IntegrationTestCase
{
    /**
     * @return array<string, array{0: string, 1: class-string, 2: string}>
     */
    public static function routeProvider(): array
    {
        return [
            'optimizer status' => ['rankroute/optimizer/status', OptimizerController::class, 'status'],
            'optimizer export' => ['rankroute/optimizer/export', OptimizerController::class, 'export'],
            'optimizer import' => ['rankroute/optimizer/import', OptimizerController::class, 'import'],
            'seo import' => ['rankroute/seo/import', SeoController::class, 'import'],
            'text export' => ['rankroute/text/export', TextController::class, 'export'],
            'text import' => ['rankroute/text/import', TextController::class, 'import'],
            'text verify' => ['rankroute/text/verify', TextController::class, 'verify'],
        ];
    }

    #[DataProvider('routeProvider')]
    public function testRouteResolvesToTheIntendedControllerAction(
        string $route,
        string $expectedControllerClass,
        string $expectedActionId,
    ): void {
        // A web request loads the plugin, which registers it as a Yii module under its own
        // handle; createController() needs that done first.
        CraftHarness::useWebRequest();

        $resolved = Craft::$app->createController($route);

        self::assertNotFalse($resolved, "\"{$route}\" did not resolve to a controller.");

        [$controller, $actionId] = $resolved;

        self::assertInstanceOf($expectedControllerClass, $controller);
        self::assertSame($expectedActionId, $actionId);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function removedLegacyRouteProvider(): array
    {
        return [
            'optimized-entry' => ['_craft-entry-optimizer/optimized-entry'],
            'optimized-entry/export' => ['_craft-entry-optimizer/optimized-entry/export'],
            'optimized-entry/import' => ['_craft-entry-optimizer/optimized-entry/import'],
            'api/import' => ['_craft-seo-import/api/import'],
        ];
    }

    #[DataProvider('removedLegacyRouteProvider')]
    public function testRemovedLegacyRouteDoesNotResolve(string $route): void
    {
        CraftHarness::useWebRequest();

        $resolves = Craft::$app->createController($route) !== false;

        self::assertFalse($resolves, "\"{$route}\" still resolves to a controller.");
    }

    public function testStatusIsReachableWithoutAKey(): void
    {
        $response = $this->runAction('rankroute/optimizer/status');

        self::assertSame(200, $response->getStatusCode());
        self::assertStatusPayload($response->data);
    }

    /**
     * The status body is a contract with n8n: every key, and the advertised paths.
     */
    private static function assertStatusPayload(mixed $data): void
    {
        self::assertSame([
            'plugin' => 'RankRoute',
            'version' => CraftHarness::plugin()->getVersion(),
            'status' => 'active',
            'endpoints' => [
                'export' => 'rankroute/optimizer/export',
                'import' => 'rankroute/optimizer/import',
                'seoImport' => 'rankroute/seo/import',
                'textExport' => 'rankroute/text/export',
                'textImport' => 'rankroute/text/import',
                'textVerify' => 'rankroute/text/verify',
                'textCreate' => 'rankroute/text/create',
                'textTemplates' => 'rankroute/text/templates',
                'textSites' => 'rankroute/text/sites',
            ],
        ], $data);
    }

    public function testSeoImportDispatchesThroughToSeoImport(): void
    {
        $this->setApiKey('correct-key');

        try {
            $this->runAction('rankroute/seo/import', 'Bearer correct-key', rawBody: '');
            self::fail('Expected a BadRequestHttpException.');
        } catch (BadRequestHttpException $e) {
            self::assertSame('No JSON data provided in request body.', $e->getMessage());
        }
    }
}
