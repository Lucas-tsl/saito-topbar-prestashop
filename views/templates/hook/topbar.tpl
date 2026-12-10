{**
 * Saito Top Bar — barre d'information défilante (module saitotopbar)
 * @author Lucas Troteseil <https://lucas-troteseil.fr/> · AFL-3.0
 * Une diapositive « avis » + des messages promo. Chevrons si plus d'une diapositive.
 * Les diapositives sont empilées (grille) : la hauteur ne saute pas d'un message à l'autre.
 *}
{assign var="saitotb_count" value=$saitotb.slides|count}
<div class="saito-topbar{if $saitotb_count > 1} saito-topbar--multi{/if}" id="saito-topbar"
     {if $saitotb_count > 1}role="region" aria-roledescription="{l s='carrousel' mod='saitotopbar'}" aria-label="{l s='Informations de la boutique' mod='saitotopbar'}"{/if}
     data-interval="{$saitotb.interval|intval}"
     style="--saitotb-text:{$saitotb.color_text|escape:'html':'UTF-8'};--saitotb-stars:{$saitotb.color_stars|escape:'html':'UTF-8'};background-color:{$saitotb.slides[0].bg|escape:'html':'UTF-8'}">

    {if $saitotb_count > 1}
        <button type="button" class="saito-topbar__nav saito-topbar__nav--prev" aria-controls="saito-topbar-track" aria-label="{l s='Message précédent' mod='saitotopbar'}">
            <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M15.41 7.41 14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
        </button>
    {/if}

    <ul class="saito-topbar__track" id="saito-topbar-track">
        {foreach from=$saitotb.slides item=slide name=saitotb}
            <li class="saito-topbar__slide saito-topbar__slide--{$slide.type}{if $smarty.foreach.saitotb.first} is-active{/if}"
                data-bg="{$slide.bg|escape:'html':'UTF-8'}"
                {if $saitotb_count > 1}role="group" aria-roledescription="{l s='diapositive' mod='saitotopbar'}" aria-label="{$smarty.foreach.saitotb.iteration} / {$saitotb_count}"{/if}
                {if !$smarty.foreach.saitotb.first}aria-hidden="true"{/if}>

                {if $slide.type == 'rating'}
                    {if $saitotb.link}<a class="saito-topbar__content" href="{$saitotb.link|escape:'html':'UTF-8'}">{else}<p class="saito-topbar__content">{/if}
                        {if $saitotb.rating > 0}
                            <span class="saito-topbar__stars" role="img" aria-label="{l s='Note moyenne : %s sur 5' sprintf=[$saitotb.rating_display] mod='saitotopbar'}">
                                <span class="saito-topbar__stars-bg" aria-hidden="true">{for $s=1 to 5}<svg viewBox="0 0 24 24" focusable="false"><path d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>{/for}</span>
                                <span class="saito-topbar__stars-fg" aria-hidden="true" style="width:{$saitotb.rating_percent|floatval}%">{for $s=1 to 5}<svg viewBox="0 0 24 24" focusable="false"><path d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>{/for}</span>
                            </span>
                            <strong class="saito-topbar__score" aria-hidden="true">{$saitotb.rating_display}/5</strong>
                        {/if}
                        {if $slide.text}
                            <span class="saito-topbar__text{if $slide.text_short} saito-topbar__text--long{/if}">{$slide.text|escape:'html':'UTF-8'}</span>
                            {if $slide.text_short}<span class="saito-topbar__text saito-topbar__text--short">{$slide.text_short|escape:'html':'UTF-8'}</span>{/if}
                        {/if}
                    {if $saitotb.link}</a>{else}</p>{/if}
                {else}
                    <div class="saito-topbar__content saito-topbar__html">{$slide.html nofilter}</div>
                {/if}
            </li>
        {/foreach}
    </ul>

    {if $saitotb_count > 1}
        <button type="button" class="saito-topbar__nav saito-topbar__nav--next" aria-controls="saito-topbar-track" aria-label="{l s='Message suivant' mod='saitotopbar'}">
            <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M8.59 16.59 10 18l6-6-6-6-1.41 1.41L13.17 12z"/></svg>
        </button>
    {/if}
</div>
