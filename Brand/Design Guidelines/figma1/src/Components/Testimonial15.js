import React from 'react'
import './Testimonial15.css'
import ImgAsset from '../public'
export default function Testimonial15 () {
	return (
		<div className='Testimonial15_Testimonial15'>
			<div className='Content'>
				<img className='PlaceholderImage' src = {ImgAsset.Testimonial15_PlaceholderImage} />
				<div className='Content_1'>
					<div className='Stars'>
						<img className='Vector' src = {ImgAsset.Testimonial15_Vector} />
						<img className='Vector_1' src = {ImgAsset.Testimonial15_Vector_1} />
						<img className='Vector_2' src = {ImgAsset.Testimonial15_Vector_2} />
						<img className='Vector_3' src = {ImgAsset.Testimonial15_Vector_3} />
						<img className='Vector_4' src = {ImgAsset.Testimonial15_Vector_4} />
					</div>
					<span className='LoremipsumdolorsitametconsecteturadipiscingelitSuspendissevariusenimineroselementumtristiqueDuiscursusmiquisviverraornareerosdolorinterdumnullautcommododiamliberovitaeerat'>"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat."</span>
					<div className='Avatar'>
						<div className='AvatarContent'>
							<span className='NameSurname'>Name Surname</span>
							<span className='PositionCompanyname'>Position, Company name</span>
						</div>
						<img className='Divider' src = {ImgAsset.Testimonial15_Divider} />
						<div className='WebflowBlack'>
							<img className='Vector_5' src = {ImgAsset.Testimonial15_Vector_5} />
						</div>
					</div>
				</div>
			</div>
			<div className='Content_2'>
				<div className='SliderDots'>
					<div className='Dot'/>
					<div className='Dot_1'/>
					<div className='Dot_2'/>
					<div className='Dot_3'/>
					<div className='Dot_4'/>
				</div>
				<div className='SliderButtons'>
				</div>
			</div>
		</div>
	)
}