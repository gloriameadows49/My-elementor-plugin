@echo off
echo Creating Custom Builder Plugin Structure...

:: Root plugin folder
mkdir wordpress-plugin\custom-builder

:: Main files
type nul > wordpress-plugin\custom-builder\custom-builder.php
type nul > wordpress-plugin\custom-builder\uninstall.php
type nul > wordpress-plugin\custom-builder\readme.txt
type nul > wordpress-plugin\custom-builder\composer.json
type nul > wordpress-plugin\custom-builder\package.json
type nul > wordpress-plugin\custom-builder\vite.config.ts

:: includes
mkdir wordpress-plugin\custom-builder\includes
type nul > wordpress-plugin\custom-builder\includes\Autoloader.php
type nul > wordpress-plugin\custom-builder\includes\Plugin.php
type nul > wordpress-plugin\custom-builder\includes\Loader.php
type nul > wordpress-plugin\custom-builder\includes\Helpers.php
type nul > wordpress-plugin\custom-builder\includes\Constants.php

:: admin
mkdir wordpress-plugin\custom-builder\admin
mkdir wordpress-plugin\custom-builder\admin\views
type nul > wordpress-plugin\custom-builder\admin\Admin.php
type nul > wordpress-plugin\custom-builder\admin\Menu.php
type nul > wordpress-plugin\custom-builder\admin\Assets.php
type nul > wordpress-plugin\custom-builder\admin\BuilderPage.php
type nul > wordpress-plugin\custom-builder\admin\views\builder.php

:: api
mkdir wordpress-plugin\custom-builder\api
type nul > wordpress-plugin\custom-builder\api\RestApi.php
type nul > wordpress-plugin\custom-builder\api\SavePage.php
type nul > wordpress-plugin\custom-builder\api\LoadPage.php
type nul > wordpress-plugin\custom-builder\api\DeletePage.php
type nul > wordpress-plugin\custom-builder\api\UpdatePage.php

:: frontend
mkdir wordpress-plugin\custom-builder\frontend
type nul > wordpress-plugin\custom-builder\frontend\Renderer.php
type nul > wordpress-plugin\custom-builder\frontend\AssetLoader.php
type nul > wordpress-plugin\custom-builder\frontend\Frontend.php

:: widgets
mkdir wordpress-plugin\custom-builder\widgets
mkdir wordpress-plugin\custom-builder\widgets\Heading
mkdir wordpress-plugin\custom-builder\widgets\Text
mkdir wordpress-plugin\custom-builder\widgets\Button
mkdir wordpress-plugin\custom-builder\widgets\Image
mkdir wordpress-plugin\custom-builder\widgets\Divider

type nul > wordpress-plugin\custom-builder\widgets\Heading\Widget.php
type nul > wordpress-plugin\custom-builder\widgets\Heading\Render.php
type nul > wordpress-plugin\custom-builder\widgets\Heading\Style.php
type nul > wordpress-plugin\custom-builder\widgets\Heading\schema.json

type nul > wordpress-plugin\custom-builder\widgets\WidgetManager.php

:: controls
mkdir wordpress-plugin\custom-builder\controls
type nul > wordpress-plugin\custom-builder\controls\Color.php
type nul > wordpress-plugin\custom-builder\controls\Typography.php
type nul > wordpress-plugin\custom-builder\controls\Margin.php
type nul > wordpress-plugin\custom-builder\controls\Padding.php
type nul > wordpress-plugin\custom-builder\controls\Border.php
type nul > wordpress-plugin\custom-builder\controls\Radius.php
type nul > wordpress-plugin\custom-builder\controls\Shadow.php

:: templates
mkdir wordpress-plugin\custom-builder\templates
type nul > wordpress-plugin\custom-builder\templates\importer.php
type nul > wordpress-plugin\custom-builder\templates\exporter.php
type nul > wordpress-plugin\custom-builder\templates\manager.php

:: storage
mkdir wordpress-plugin\custom-builder\storage
type nul > wordpress-plugin\custom-builder\storage\JsonStorage.php
type nul > wordpress-plugin\custom-builder\storage\PostMeta.php

:: theme-builder
mkdir wordpress-plugin\custom-builder\theme-builder
type nul > wordpress-plugin\custom-builder\theme-builder\Header.php
type nul > wordpress-plugin\custom-builder\theme-builder\Footer.php
type nul > wordpress-plugin\custom-builder\theme-builder\Archive.php
type nul > wordpress-plugin\custom-builder\theme-builder\Single.php

:: woocommerce
mkdir wordpress-plugin\custom-builder\woocommerce
type nul > wordpress-plugin\custom-builder\woocommerce\Product.php
type nul > wordpress-plugin\custom-builder\woocommerce\Cart.php
type nul > wordpress-plugin\custom-builder\woocommerce\Checkout.php
type nul > wordpress-plugin\custom-builder\woocommerce\Account.php

:: assets
mkdir wordpress-plugin\custom-builder\assets
mkdir wordpress-plugin\custom-builder\assets\css
mkdir wordpress-plugin\custom-builder\assets\js
mkdir wordpress-plugin\custom-builder\assets\icons
mkdir wordpress-plugin\custom-builder\assets\fonts
mkdir wordpress-plugin\custom-builder\assets\images

:: build folder
mkdir wordpress-plugin\custom-builder\build

echo.
echo ✅ Custom Builder Plugin Structure Created Successfully!
pause