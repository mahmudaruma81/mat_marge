<?xml version="1.0" encoding="ISO-8859-1"?>
<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">
    <channel>
    <title>Matendes</title>
    <link>https://matendes.com</link>
    <description>Descubra a variedade impressionante de produtos disponveis no marketplace Matendes. Encontre moda atualizada, ferramentas de qualidade, computadores e acessórios tecnológicos, brinquedos divertidos para crianças, joias elegantes e muito mais. Desfrute da conveniência de comprar tudo o que precisa em um só lugar, no Matendes!</description>
        @foreach ($products as $product)
                <item>
                    <g:id>{{$product->id}}</g:id>
                    <title>{{$product->name}}</title>
                    <link>{{route('product', $product->slug)}}</link>
                    <description>{{($product->description)}}</description>
                    <g:image_link>{{get_image($product->thumbnail)}}</g:image_link>
                    <g:price>{{home_discounted_base_price($product)}}</g:price>
                    <g:condition>new</g:condition>
                    <g:availability>in stock</g:availability>
                </item>
        @endforeach
    </channel>
</rss>