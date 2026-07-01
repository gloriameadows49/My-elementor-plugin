<?php

class AssetBuilder {

    private TreeScanner $scanner;
    private WidgetResolver $resolver;
    private AssetRegistry $registry;

    public function __construct(
        TreeScanner $scanner,
        WidgetResolver $resolver,
        AssetRegistry $registry
    ) {
        $this->scanner  = $scanner;
        $this->resolver = $resolver;
        $this->registry = $registry;
    }

    public function build(array $tree): AssetRegistry {

        $widgets = $this->scanner->scan($tree);

        if (empty($widgets)) {
            return $this->registry;
        }

        foreach (array_keys($widgets) as $type) {

            $assets = $this->resolver->get_assets($type);

            if (!empty($assets)) {
                $this->registry->register($assets);
            }
        }

        return $this->registry;
    }
}