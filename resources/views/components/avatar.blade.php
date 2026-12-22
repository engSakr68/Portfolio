@props([
    'pose' => 'wave',
    'bubbleClass' => '',
])

{{--
    An illustrated Mohamed, drawn from his photo. In the "wave" pose he waves
    hello; in the "point" pose he points to the right. resources/js/avatar.js
    starts the gestures and makes the eyes follow the pointer.
--}}
@php
    $id = 'avatar-'.$pose;
    $skin = '#c68a62';
    $skinShadow = '#a86d48';
    $hair = '#1a1411';
    $beard = '#33241b';
    $shirt = '#1f2f5c';
    $collar = '#2b3f78';
@endphp

<div data-avatar data-pose="{{ $pose }}" {{ $attributes->merge(['class' => 'avatar relative']) }}>
    <svg viewBox="{{ $pose === 'point' ? '0 0 440 400' : '0 0 360 400' }}" class="block h-auto w-full overflow-visible" aria-hidden="true" focusable="false">
        <defs>
            <clipPath id="{{ $id }}-eye-left"><path d="M140 186C144 175 166 175 170 186 166 196 144 196 140 186Z" /></clipPath>
            <clipPath id="{{ $id }}-eye-right"><path d="M190 186C194 175 216 175 220 186 216 196 194 196 190 186Z" /></clipPath>
            <clipPath id="{{ $id }}-mouth"><path d="M154 241C166 247 194 247 206 241 203 255 193 262 180 262 167 262 157 255 154 241Z" /></clipPath>
        </defs>

        <g class="avatar-body">
            {{-- The gesturing arm sits behind the shirt, so it disappears when lowered. --}}
            @if ($pose === 'point')
                <g class="avatar-arm" style="--arm-rest: 125deg">
                    <path d="M262 342 330 304" stroke="{{ $shirt }}" stroke-width="42" stroke-linecap="round" />
                    <g class="avatar-forearm" style="transform-origin: 330px 304px">
                        <path d="M330 304 392 270" stroke="{{ $skin }}" stroke-width="25" stroke-linecap="round" />
                        <path d="M325 307 337 300" stroke="{{ $collar }}" stroke-width="31" />
                        <circle cx="400" cy="264" r="15" fill="{{ $skin }}" />
                        <path d="M410 256 432 242" stroke="{{ $skin }}" stroke-width="9" stroke-linecap="round" />
                        <path d="M392 254 404 248" stroke="{{ $skin }}" stroke-width="8" stroke-linecap="round" />
                        <path d="M391 271Q399 276 408 269" stroke="{{ $skinShadow }}" stroke-width="2" fill="none" stroke-linecap="round" />
                    </g>
                </g>
            @else
                <g class="avatar-arm" style="--arm-rest: 150deg">
                    <path d="M262 342 306 270" stroke="{{ $shirt }}" stroke-width="42" stroke-linecap="round" />
                    <g class="avatar-forearm" style="transform-origin: 306px 270px">
                        <path d="M306 270 316 198" stroke="{{ $skin }}" stroke-width="26" stroke-linecap="round" />
                        <path d="M305 278 307 263" stroke="{{ $collar }}" stroke-width="32" />
                        <rect x="300" y="156" width="34" height="40" rx="16" fill="{{ $skin }}" transform="rotate(4 317 176)" />
                        <g stroke="{{ $skin }}" stroke-width="9" stroke-linecap="round">
                            <path d="M305 164 302 141M313 160 312 133M321 160 322 134M329 164 332 143" />
                        </g>
                        <path d="M303 183 290 170" stroke="{{ $skin }}" stroke-width="10" stroke-linecap="round" />
                        <path d="M309 171C313 175 321 175 326 171" stroke="{{ $skinShadow }}" stroke-width="2" fill="none" stroke-linecap="round" />
                    </g>
                </g>
            @endif

            {{-- Shirt and neck --}}
            <path d="M157 255H203L205 314C194 324 166 324 155 314Z" fill="{{ $skin }}" />
            <path d="M157 255H203L204 284C190 296 170 296 156 284Z" fill="{{ $skinShadow }}" />
            <path d="M34 400C38 350 80 324 132 314L154 309H206L228 314C280 324 322 350 326 400Z" fill="{{ $shirt }}" />
            <path d="M228 316C280 326 322 352 326 400H288C284 364 264 338 228 322Z" fill="#192650" />
            <path d="M160 309 180 342 200 309Z" fill="{{ $skin }}" />
            <path d="M150 306 180 344 170 356 136 318Z" fill="{{ $collar }}" />
            <path d="M210 306 180 344 190 356 224 318Z" fill="{{ $collar }}" />
            <path d="M180 348V400" stroke="#16224a" stroke-width="2" />
            <circle cx="180" cy="370" r="2.4" fill="#3a5299" />
            <circle cx="180" cy="392" r="2.4" fill="#3a5299" />

            <g class="avatar-head">
                {{-- Ears --}}
                <ellipse cx="116" cy="192" rx="12" ry="18" fill="{{ $skin }}" />
                <ellipse cx="244" cy="192" rx="12" ry="18" fill="{{ $skin }}" />
                <path d="M118 182C110 186 110 198 118 202M242 182C250 186 250 198 242 202" stroke="{{ $skinShadow }}" stroke-width="3" fill="none" stroke-linecap="round" />

                {{-- Face --}}
                <path d="M180 100C222 100 244 128 244 174 244 216 234 250 213 270 201 281 191 287 180 287 169 287 159 281 147 270 126 250 116 216 116 174 116 128 138 100 180 100Z" fill="{{ $skin }}" />
                <path d="M222 118C238 134 244 152 244 174 244 216 234 250 213 270 224 246 230 214 230 180 230 156 228 136 222 118Z" fill="#b77a53" opacity="0.55" />
                <ellipse cx="142" cy="218" rx="10" ry="5.5" fill="#e08a6a" opacity="0.28" />
                <ellipse cx="218" cy="218" rx="10" ry="5.5" fill="#e08a6a" opacity="0.28" />

                {{-- Short beard and stubble --}}
                <path d="M124 200C126 226 134 244 146 251 154 257 156 266 165 272H195C204 266 206 257 214 251 226 244 234 226 236 200 226 214 214 224 200 226H160C146 224 134 214 124 200Z" fill="{{ $beard }}" opacity="0.2" />
                <path d="M117 192C118 230 128 255 147 271 159 282 169 289 180 289 191 289 201 282 213 271 232 255 242 230 243 192L238 196C237 224 229 242 217 250 209 256 205 263 197 266 190 268 170 268 163 266 155 263 151 256 143 250 131 242 123 224 122 196Z" fill="{{ $beard }}" opacity="0.88" />
                <path d="M115 160 124 158C123 172 123 186 122 197L117 193C116 182 115 171 115 160ZM245 160 236 158C237 172 237 186 238 197L243 193C244 182 245 171 245 160Z" fill="{{ $beard }}" />

                {{-- Mouth: a wide, open smile --}}
                <path d="M154 241C166 247 194 247 206 241 203 255 193 262 180 262 167 262 157 255 154 241Z" fill="#5c1f1c" />
                <g clip-path="url(#{{ $id }}-mouth)">
                    <rect x="150" y="237" width="60" height="13" fill="#fff" />
                    <ellipse cx="180" cy="263" rx="12" ry="5" fill="#c9574f" />
                </g>
                <path d="M154 238C162 231 173 231 180 235 187 231 198 231 206 238 198 237 189 239 180 241 171 239 162 237 154 238Z" fill="{{ $beard }}" />

                {{-- Nose --}}
                <path d="M178 196C176 207 170 215 172 221 174 226 184 227 189 223" stroke="#8f5a3a" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round" />

                {{-- Eyes --}}
                <path d="M145 198Q155 202 165 198M195 198Q205 202 215 198" stroke="{{ $skinShadow }}" stroke-width="1.6" fill="none" stroke-linecap="round" opacity="0.75" />
                <g class="avatar-eye">
                    <path d="M140 186C144 175 166 175 170 186 166 196 144 196 140 186Z" fill="#fff" />
                    <g clip-path="url(#{{ $id }}-eye-left)">
                        <g class="avatar-iris">
                            <circle cx="155" cy="186" r="7.2" fill="#4a2c1a" />
                            <circle cx="155" cy="186" r="3.2" fill="#140b06" />
                            <circle cx="157.4" cy="183.6" r="1.7" fill="#fff" />
                        </g>
                    </g>
                    <path d="M140 186C144 175 166 175 170 186" stroke="#2a1a12" stroke-width="2.4" fill="none" stroke-linecap="round" />
                </g>
                <g class="avatar-eye">
                    <path d="M190 186C194 175 216 175 220 186 216 196 194 196 190 186Z" fill="#fff" />
                    <g clip-path="url(#{{ $id }}-eye-right)">
                        <g class="avatar-iris">
                            <circle cx="205" cy="186" r="7.2" fill="#4a2c1a" />
                            <circle cx="205" cy="186" r="3.2" fill="#140b06" />
                            <circle cx="207.4" cy="183.6" r="1.7" fill="#fff" />
                        </g>
                    </g>
                    <path d="M190 186C194 175 216 175 220 186" stroke="#2a1a12" stroke-width="2.4" fill="none" stroke-linecap="round" />
                </g>

                {{-- Eyebrows --}}
                <g class="avatar-brows" fill="{{ $hair }}">
                    <path d="M137 168C146 159 162 157 173 161 174 163 173 166 171 166 161 164 149 166 140 172 137 173 135 170 137 168Z" />
                    <path d="M223 168C214 159 198 157 187 161 186 163 187 166 189 166 199 164 211 166 220 172 223 173 225 170 223 168Z" />
                </g>

                {{-- Curly hair --}}
                <g fill="{{ $hair }}">
                    <path d="M114 176C106 124 128 74 180 68 232 74 254 124 246 176 242 154 234 140 222 132 200 122 160 122 138 132 126 140 118 154 114 176Z" />
                    <circle cx="180" cy="104" r="36" />
                    <circle cx="122" cy="146" r="15" />
                    <circle cx="126" cy="120" r="17" />
                    <circle cx="140" cy="96" r="18" />
                    <circle cx="160" cy="80" r="19" />
                    <circle cx="184" cy="74" r="20" />
                    <circle cx="206" cy="78" r="19" />
                    <circle cx="226" cy="92" r="18" />
                    <circle cx="240" cy="114" r="17" />
                    <circle cx="243" cy="140" r="15" />
                    <circle cx="138" cy="128" r="11" />
                    <circle cx="156" cy="121" r="12" />
                    <circle cx="176" cy="118" r="12" />
                    <circle cx="196" cy="119" r="12" />
                    <circle cx="214" cy="124" r="11" />
                    <circle cx="229" cy="132" r="10" />
                </g>
                <path d="M130 118a7 7 0 0 1 10-6M150 92a7 7 0 0 1 11-4M174 78a7 7 0 0 1 11-2M200 80a7 7 0 0 1 10 3M220 96a7 7 0 0 1 8 7M232 122a6 6 0 0 1 4 9M160 108a6 6 0 0 1 9-2M190 100a6 6 0 0 1 9 2M144 132a5 5 0 0 1 8-3M200 124a5 5 0 0 1 8 1M118 140a5 5 0 0 1 6-5M176 124a5 5 0 0 1 8-1" stroke="#3b2a20" stroke-width="2.4" fill="none" stroke-linecap="round" />
            </g>
        </g>
    </svg>

    @if ($slot->isNotEmpty())
        <p data-avatar-bubble aria-hidden="true" class="avatar-bubble absolute max-w-60 rounded-2xl bg-surface px-4 py-2.5 text-sm leading-snug font-semibold text-ink shadow-lift inset-ring inset-ring-line {{ $bubbleClass }}">{{ $slot }}</p>
    @endif
</div>
