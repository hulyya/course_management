<?php
namespace src\app\view;

abstract class Page
{
    protected Template $template;
    protected array $data = [];

    public function __construct()
    {
        $this->template = new class(Template::getInstance(), new DataProvider()) extends Template {
            
            public function __construct(
                private Template $inner,
                private DataProvider $provider
            ) {}

            public function render(string $template, array $context = []): string{
                return $this->inner->render(
                    $template,
                    array_merge($this->provider->getGlobalData(), $context)
                );
            }
        };
    }

    public function setData(array $data): void{
        $this->data = $data;
    }

    abstract public function render(): string;
}
