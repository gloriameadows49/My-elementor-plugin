@echo off

echo Creating builder-app structure...

mkdir builder-app
mkdir builder-app\src

mkdir builder-app\src\core
mkdir builder-app\src\engine
mkdir builder-app\src\widgets

type nul > builder-app\src\core\store.ts
type nul > builder-app\src\core\tree.ts
type nul > builder-app\src\core\actions.ts
type nul > builder-app\src\core\types.ts
type nul > builder-app\src\core\utils.ts

type nul > builder-app\src\engine\BuilderEngine.tsx
type nul > builder-app\src\engine\Canvas.tsx
type nul > builder-app\src\engine\Navigator.tsx
type nul > builder-app\src\engine\WidgetRenderer.tsx

type nul > builder-app\src\widgets\registry.ts
type nul > builder-app\src\widgets\Heading.tsx
type nul > builder-app\src\widgets\Button.tsx
type nul > builder-app\src\widgets\Image.tsx
type nul > builder-app\src\widgets\Text.tsx

type nul > builder-app\src\App.tsx

echo Done! Folder structure created successfully.
pause